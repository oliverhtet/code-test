<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/User.php';

use \Firebase\JWT\JWT;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$key = $_ENV['JWT_SECRET'];

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['REQUEST_URI'], '/'));

if ($request[0] === 'api') {
    array_shift($request);
}

$endpoint = $request[0] ?? '';

switch ($endpoint) {
    case 'products':
        handleProducts($method, $request);
        break;
    case 'transactions':
        handleTransactions($method, $request);
        break;
    case 'users':
        handleUsers($method, $request);
        break;
    case 'v1':
        handleV1($method, $request);
        break;
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Endpoint not found']);
        break;
}

function handleProducts($method, $request) {
    global $key;

    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';

    if (!$authHeader) {
        http_response_code(401);
        echo json_encode(['error' => 'Token required']);
        return;
    }

    // Extract token from 'Bearer <token>'
    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        $jwt = $matches[1];
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid Authorization header']);
        return;
    }

    try {
        $decoded = JWT::decode($jwt, new \Firebase\JWT\Key($key, 'HS256'));
        $user_id = $decoded->user_id;
        $user_role = $decoded->role;
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid token']);
        return;
    }

    $productModel = new Product();

    // Check if this is a purchase request: POST /products/{id}/purchase
    if ($method === 'POST' && isset($request[1]) && isset($request[2]) && $request[2] === 'purchase') {
        $id = $request[1];
        $input = json_decode(file_get_contents('php://input'), true);
        $quantity = $input['quantity'] ?? 0;

        if (!is_numeric($quantity) || $quantity <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Quantity must be positive number']);
            return;
        }

        $product = $productModel->getById($id);
        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
            return;
        }

        if ($quantity > $product['quantity_available']) {
            http_response_code(400);
            echo json_encode(['error' => 'Not enough quantity available']);
            return;
        }

        // Purchase logic: create transaction and update product quantity
        require_once __DIR__ . '/../models/Transaction.php';
        $transactionModel = new Transaction();
        $total_price = $quantity * $product['price'];

        try {
            $transactionModel->create($user_id, $id, $quantity, $total_price);
            $productModel->purchase($user_id, $id, $quantity);
            echo json_encode(['message' => 'Purchase successful']);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        return;
    }

    switch ($method) {
        case 'GET':
            $id = $request[1] ?? null;
            if ($id) {
                $product = $productModel->getById($id);
                if (!$product) {
                    http_response_code(404);
                    echo json_encode(['error' => 'Product not found']);
                    return;
                }
                echo json_encode(['data' => $product]);
            } else {
                $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
                $limit = isset($_GET['limit']) ? max(1, intval($_GET['limit'])) : 10;
                $offset = ($page - 1) * $limit;
                $total = $productModel->countAll();
                $products = $productModel->getPaginated($limit, $offset);
                $pagination = [
                    'page' => $page,
                    'limit' => $limit,
                    'total' => $total,
                    'pages' => ceil($total / $limit),
                ];
                $response = [
                    'success' => true,
                    'message' => 'Products retrieved successfully',
                    'data' => $products,
                    'pagination' => $pagination,
                ];
                echo json_encode($response);
            }
            break;
        case 'POST':
            if ($user_role !== 'Admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden: Admins only']);
                return;
            }
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['name'], $data['price'], $data['quantity'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing product data']);
                return;
            }
            $productModel->create($data['name'], $data['price'], $data['quantity']);
            echo json_encode(['message' => 'Product created']);
            break;
        case 'PUT':
            if ($user_role !== 'Admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden: Admins only']);
                return;
            }
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $request[1] ?? null;
            if (!$id || !isset($data['name'], $data['price'], $data['quantity'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing product ID or data']);
                return;
            }
            $productModel->update($id, $data['name'], $data['price'], $data['quantity']);
            echo json_encode(['message' => 'Product updated']);
            break;
        case 'DELETE':
            if ($user_role !== 'Admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden: Admins only']);
                return;
            }
            $id = $request[1] ?? null;
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing product ID']);
                return;
            }
            $productModel->delete($id);
            echo json_encode(['message' => 'Product deleted']);
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
}
function handleTransactions($method, $request) {
    global $key;

    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';

    if (!$authHeader) {
        http_response_code(401);
        echo json_encode(['error' => 'Token required']);
        return;
    }

    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        $jwt = $matches[1];
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid Authorization header']);
        return;
    }

    try {
        $decoded = JWT::decode($jwt, new \Firebase\JWT\Key($key, 'HS256'));
        $user_id = $decoded->user_id;
        $user_role = $decoded->role;
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid token']);
        return;
    }

    $transactionModel = new Transaction();

    switch ($method) {
        case 'GET':
            if ($user_role === 'Admin') {
                $transactions = $transactionModel->getAll();
            } else {
                // For regular users, return only their transactions
                $transactions = $transactionModel->getByUserId($user_id);
            }
            echo json_encode($transactions);
            break;
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['product_id'], $data['quantity'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing transaction data']);
                return;
            }
            $product_id = $data['product_id'];
            $quantity = $data['quantity'];
            // Assume purchase method handles stock and transaction creation
            $result = $transactionModel->create($user_id, $product_id, $quantity, $quantity * 0); // total_price to be calculated properly
            if ($result) {
                echo json_encode(['message' => 'Transaction created']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Transaction failed']);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
}

function handleUsers($method, $request) {
    global $key;

    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';

    if (!$authHeader) {
        http_response_code(401);
        echo json_encode(['error' => 'Token required']);
        return;
    }

    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        $jwt = $matches[1];
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid Authorization header']);
        return;
    }

    try {
        $decoded = JWT::decode($jwt, new \Firebase\JWT\Key($key, 'HS256'));
        $user_role = $decoded->role;
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid token']);
        return;
    }

    if ($user_role !== 'Admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden: Admins only']);
        return;
    }

    $userModel = new User();

    switch ($method) {
        case 'GET':
            $users = $userModel->getAll();
            echo json_encode($users);
            break;
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['username'], $data['password'], $data['role'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing user data']);
                return;
            }
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $userModel->create($data['username'], $hashedPassword, $data['role']);
            echo json_encode(['message' => 'User created']);
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
}

function handleV1($method, $request) {
    if ($request[1] === 'login') {
        handleLogin($method);
    } elseif ($request[1] === 'products') {
        handleProducts($method, array_slice($request, 1));
    } elseif ($request[1] === 'transactions') {
        handleTransactions($method, array_slice($request, 1));
    } elseif ($request[1] === 'users') {
        handleUsers($method, array_slice($request, 1));
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Endpoint not found']);
    }
}

function handleLogin($method) {
    global $key;
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!isset($data['username'], $data['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing login data']);
            return;
        }
        $userModel = new User();
        $user = $userModel->getByUsername($data['username']);
        if ($user && password_verify($data['password'], $user['password'])) {
            $payload = [
                'user_id' => $user['id'],
                'role' => $user['role'],
                'iat' => time(),
                'exp' => time() + 3600
            ];
            $jwt = JWT::encode($payload, $key, 'HS256');
            echo json_encode(['token' => $jwt]);
        } else {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
    }
}

<?php

require_once __DIR__ . '/../controllers/ProductsController.php';
require_once __DIR__ . '/../controllers/TransactionsController.php';
require_once __DIR__ . '/../api/ProductsApiController.php';
require_once __DIR__ . '/../api/UsersApiController.php';
require_once __DIR__ . '/../api/TransactionsApiController.php';
require_once __DIR__ . '/../helpers/Auth.php';

$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Parse URL to get path without query string
$parsedUrl = parse_url($request);
$path = $parsedUrl['path'] ?? '/';

$routes = [
    'GET' => [
        '/' => function() { header('Location: /products'); },
        '/login' => function() { include __DIR__ . '/../views/auth/login.php'; },
        '/register' => function() { include __DIR__ . '/../views/auth/register.php'; },
        '/logout' => function() {
            Auth::logout();
            header('Location: /login');
            exit;
        },
        '/products' => [ProductsController::class, 'index'],
        '/products/create' => [ProductsController::class, 'create'],
        '/products/edit/(\d+)' => [ProductsController::class, 'edit'],
        '/products/purchase/(\d+)' => [ProductsController::class, 'purchase'],
        '/transactions/user' => [TransactionsController::class, 'user'],
        '/transactions/admin' => [TransactionsController::class, 'admin'],
        '/api/v1/products' => [ProductsApiController::class, 'index'],
        '/api/v1/products/(\d+)' => [ProductsApiController::class, 'show'],
        '/api/v1/users' => [UsersApiController::class, 'index'],
        '/api/v1/users/(\d+)' => [UsersApiController::class, 'show'],
        '/api/v1/transactions' => [TransactionsApiController::class, 'index'],
        '/api/v1/transactions/(\d+)' => [TransactionsApiController::class, 'show'],
        '/api/v1/transactions/user' => [TransactionsApiController::class, 'userTransactions'],
    ],
    'POST' => [
        '/login' => function() {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            if (Auth::login($username, $password)) {
                $_SESSION['toast_message'] = 'Login successful.';
                header('Location: /products');
                exit;
            } else {
                header('Location: /login?error=1');
                exit;
            }
        },
        '/register' => function() { include __DIR__ . '/../views/auth/register.php'; },
        '/products/create' => [ProductsController::class, 'create'],
        '/products/edit/(\d+)' => [ProductsController::class, 'edit'],
        '/products/purchase/(\d+)' => [ProductsController::class, 'purchase'],
        '/api/v1/login' => function() { include __DIR__ . '/../api/auth.php'; },
        '/api/v1/products' => [ProductsApiController::class, 'create'],
        '/api/v1/products/(\d+)/purchase' => [ProductsApiController::class, 'purchase'],
        '/api/v1/users' => [UsersApiController::class, 'create'],
        '/api/v1/transactions' => [TransactionsApiController::class, 'create'],
    ],
    'PUT' => [
        '/api/v1/products/(\d+)' => [ProductsApiController::class, 'update'],
        '/api/v1/users/(\d+)' => [UsersApiController::class, 'update'],
        '/api/v1/transactions/(\d+)' => [TransactionsApiController::class, 'update'],
    ],
    'DELETE' => [
        '/products/delete/(\d+)' => [ProductsController::class, 'delete'],
        '/api/v1/products/(\d+)' => [ProductsApiController::class, 'delete'],
        '/api/v1/users/(\d+)' => [UsersApiController::class, 'delete'],
        '/api/v1/transactions/(\d+)' => [TransactionsApiController::class, 'delete'],
    ],
];

$matched = false;
foreach ($routes[$method] ?? [] as $pattern => $handler) {
    if (preg_match("#^$pattern$#", $path, $matches)) {
        array_shift($matches);
        if (is_array($handler)) {
            $controller = new $handler[0]();
            $methodName = $handler[1];
            call_user_func_array([$controller, $methodName], $matches);
        } else {
            call_user_func_array($handler, $matches);
        }
        $matched = true;
        break;
    }
}

if (!$matched) {
    http_response_code(404);
    echo "404 Not Found";
}
?>

<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../helpers/Auth.php';

class ProductsApiController {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    private function sendJson($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    private function sendResponse($success, $data = null, $message = '', $statusCode = 200, $pagination = null) {
        $response = [
            'success' => $success,
            'message' => $message,
            'data' => $data,
        ];
        if ($pagination !== null) {
            $response['pagination'] = $pagination;
        }
        $this->sendJson($response, $statusCode);
    }

    private function requireLogin() {
        if (!Auth::isLoggedIn()) {
            $this->sendResponse(false, null, 'Unauthorized', 401);
        }
    }

    private function requireAdmin() {
        $this->requireLogin();
        $user = Auth::getCurrentUser();
        if ($user['role'] !== 'Admin') {
            $this->sendResponse(false, null, 'Forbidden', 403);
        }
    }

    public function index() {
        $this->requireLogin();

        // Pagination parameters
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $limit = isset($_GET['limit']) ? max(1, intval($_GET['limit'])) : 10;
        $offset = ($page - 1) * $limit;

        $total = $this->productModel->countAll();
        $products = $this->productModel->getPaginated($limit, $offset);

        $pagination = [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => ceil($total / $limit),
        ];

        $responseData = [
            'version' => '1.0',
            'data' => $products,
            'pagination' => $pagination,
        ];

        $this->sendResponse(true, $responseData, 'Products retrieved successfully', 200);
    }

    public function show($id) {
        $this->requireLogin();
        $product = $this->productModel->getById($id);
        if (!$product) {
            $this->sendResponse(false, null, 'Product not found', 404);
        }
        $this->sendResponse(true, $product, 'Product retrieved successfully');
    }

    public function create() {
        $this->requireAdmin();
        $input = json_decode(file_get_contents('php://input'), true);
        $name = $input['name'] ?? '';
        $price = $input['price'] ?? 0;
        $quantity = $input['quantity'] ?? 0;

        $errors = [];
        if (empty($name)) $errors[] = "Name is required";
        if (!is_numeric($price) || $price <= 0) $errors[] = "Price must be positive number";
        if (!is_numeric($quantity) || $quantity < 0) $errors[] = "Quantity must be non-negative number";

        if (!empty($errors)) {
            $this->sendResponse(false, null, implode('; ', $errors), 400);
        }

        $this->productModel->create($name, $price, $quantity);
        $this->sendResponse(true, null, 'Product created successfully', 201);
    }

    public function update($id) {
        $this->requireAdmin();
        $product = $this->productModel->getById($id);
        if (!$product) {
            $this->sendResponse(false, null, 'Product not found', 404);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $name = $input['name'] ?? '';
        $price = $input['price'] ?? 0;
        $quantity = $input['quantity'] ?? 0;

        $errors = [];
        if (empty($name)) $errors[] = "Name is required";
        if (!is_numeric($price) || $price <= 0) $errors[] = "Price must be positive number";
        if (!is_numeric($quantity) || $quantity < 0) $errors[] = "Quantity must be non-negative number";

        if (!empty($errors)) {
            $this->sendResponse(false, null, implode('; ', $errors), 400);
        }

        $this->productModel->update($id, $name, $price, $quantity);
        $this->sendResponse(true, null, 'Product updated successfully');
    }

    public function delete($id) {
        $this->requireAdmin();
        $product = $this->productModel->getById($id);
        if (!$product) {
            $this->sendResponse(false, null, 'Product not found', 404);
        }
        $this->productModel->delete($id);
        $this->sendResponse(true, null, 'Product deleted successfully');
    }

    public function purchase($id) {
        $this->requireLogin();
        $product = $this->productModel->getById($id);
        if (!$product) {
            $this->sendResponse(false, null, 'Product not found', 404);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $quantity = $input['quantity'] ?? 0;
        if (!is_numeric($quantity) || $quantity <= 0) {
            $this->sendResponse(false, null, 'Quantity must be positive number', 400);
        }
        if ($quantity > $product['quantity_available']) {
            $this->sendResponse(false, null, 'Not enough quantity available', 400);
        }

        $user = Auth::getCurrentUser();
        try {
            $this->productModel->purchase($user['id'], $id, $quantity);
            $this->sendResponse(true, null, 'Purchase successful');
        } catch (Exception $e) {
            $this->sendResponse(false, null, $e->getMessage(), 500);
        }
    }
}
?>

<?php

require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../helpers/Auth.php';

class TransactionsApiController {
    private $transactionModel;

    public function __construct() {
        $this->transactionModel = new Transaction();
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
        $this->requireAdmin();

        // Pagination parameters
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $limit = isset($_GET['limit']) ? max(1, intval($_GET['limit'])) : 10;
        $offset = ($page - 1) * $limit;

        $total = $this->transactionModel->countAll();
        $transactions = $this->transactionModel->getPaginated($limit, $offset);

        $pagination = [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => ceil($total / $limit),
        ];

        $responseData = [
            'version' => '1.0',
            'data' => $transactions,
            'pagination' => $pagination,
        ];

        $this->sendResponse(true, $responseData, 'Transactions retrieved successfully', 200);
    }

    public function show($id) {
        $this->requireAdmin();
        $transaction = $this->transactionModel->getById($id);
        if (!$transaction) {
            $this->sendResponse(false, null, 'Transaction not found', 404);
        }
        $this->sendResponse(true, $transaction, 'Transaction retrieved successfully');
    }

    public function create() {
        $this->requireAdmin();
        $input = json_decode(file_get_contents('php://input'), true);
        $user_id = $input['user_id'] ?? 0;
        $product_id = $input['product_id'] ?? 0;
        $quantity = $input['quantity'] ?? 0;
        $total_price = $input['total_price'] ?? 0;

        $errors = [];
        if (!is_numeric($user_id) || $user_id <= 0) $errors[] = "Valid user_id is required";
        if (!is_numeric($product_id) || $product_id <= 0) $errors[] = "Valid product_id is required";
        if (!is_numeric($quantity) || $quantity <= 0) $errors[] = "Quantity must be positive number";
        if (!is_numeric($total_price) || $total_price < 0) $errors[] = "Total price must be non-negative number";

        if (!empty($errors)) {
            $this->sendResponse(false, null, implode('; ', $errors), 400);
        }

        $this->transactionModel->create($user_id, $product_id, $quantity, $total_price);
        $this->sendResponse(true, null, 'Transaction created successfully', 201);
    }

    public function update($id) {
        $this->requireAdmin();
        $transaction = $this->transactionModel->getById($id);
        if (!$transaction) {
            $this->sendResponse(false, null, 'Transaction not found', 404);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $user_id = $input['user_id'] ?? 0;
        $product_id = $input['product_id'] ?? 0;
        $quantity = $input['quantity'] ?? 0;
        $total_price = $input['total_price'] ?? 0;

        $errors = [];
        if (!is_numeric($user_id) || $user_id <= 0) $errors[] = "Valid user_id is required";
        if (!is_numeric($product_id) || $product_id <= 0) $errors[] = "Valid product_id is required";
        if (!is_numeric($quantity) || $quantity <= 0) $errors[] = "Quantity must be positive number";
        if (!is_numeric($total_price) || $total_price < 0) $errors[] = "Total price must be non-negative number";

        if (!empty($errors)) {
            $this->sendResponse(false, null, implode('; ', $errors), 400);
        }

        $this->transactionModel->update($id, $user_id, $product_id, $quantity, $total_price);
        $this->sendResponse(true, null, 'Transaction updated successfully');
    }

    public function delete($id) {
        $this->requireAdmin();
        $transaction = $this->transactionModel->getById($id);
        if (!$transaction) {
            $this->sendResponse(false, null, 'Transaction not found', 404);
        }
        $this->transactionModel->delete($id);
        $this->sendResponse(true, null, 'Transaction deleted successfully');
    }

    public function userTransactions() {
        $this->requireLogin();
        $user = Auth::getCurrentUser();
        $transactions = $this->transactionModel->getByUserId($user['id']);
        $this->sendResponse(true, $transactions, 'User transactions retrieved successfully');
    }
}
?>

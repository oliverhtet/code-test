<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/Auth.php';

class UsersApiController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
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

        $total = $this->userModel->countAll();
        $users = $this->userModel->getPaginated($limit, $offset);

        $pagination = [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => ceil($total / $limit),
        ];

        $responseData = [
            'version' => '1.0',
            'data' => $users,
            'pagination' => $pagination,
        ];

        $this->sendResponse(true, $responseData, 'Users retrieved successfully', 200);
    }

    public function show($id) {
        $this->requireAdmin();
        $user = $this->userModel->getById($id);
        if (!$user) {
            $this->sendResponse(false, null, 'User not found', 404);
        }
        $this->sendResponse(true, $user, 'User retrieved successfully');
    }

    public function create() {
        $this->requireAdmin();
        $input = json_decode(file_get_contents('php://input'), true);
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';
        $role = $input['role'] ?? 'user';

        $errors = [];
        if (empty($username)) $errors[] = "Username is required";
        if (empty($password)) $errors[] = "Password is required";
        if (!in_array($role, ['user', 'admin'])) $errors[] = "Role must be user or admin";

        if (!empty($errors)) {
            $this->sendResponse(false, null, implode('; ', $errors), 400);
        }

        $this->userModel->create($username, $password, $role);
        $this->sendResponse(true, null, 'User created successfully', 201);
    }

    public function update($id) {
        $this->requireAdmin();
        $user = $this->userModel->getById($id);
        if (!$user) {
            $this->sendResponse(false, null, 'User not found', 404);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';
        $role = $input['role'] ?? 'user';

        $errors = [];
        if (empty($username)) $errors[] = "Username is required";
        if (!in_array($role, ['user', 'admin'])) $errors[] = "Role must be user or admin";

        if (!empty($errors)) {
            $this->sendResponse(false, null, implode('; ', $errors), 400);
        }

        $this->userModel->update($id, $username, $password, $role);
        $this->sendResponse(true, null, 'User updated successfully');
    }

    public function delete($id) {
        $this->requireAdmin();
        $user = $this->userModel->getById($id);
        if (!$user) {
            $this->sendResponse(false, null, 'User not found', 404);
        }
        $this->userModel->delete($id);
        $this->sendResponse(true, null, 'User deleted successfully');
    }
}
?>

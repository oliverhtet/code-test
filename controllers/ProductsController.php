<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../helpers/Auth.php';

class ProductsController {
    private $productModel;
    private $transactionModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->transactionModel = new Transaction();
    }

    public function index() {
        Auth::requireLogin();

        // Pagination parameters
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $limit = isset($_GET['limit']) ? max(1, intval($_GET['limit'])) : 10;
        $offset = ($page - 1) * $limit;

        // Sorting parameters
        $sortColumn = isset($_GET['sort']) ? $_GET['sort'] : 'id';
        $sortDirection = isset($_GET['direction']) ? strtoupper($_GET['direction']) : 'ASC';

        $total = $this->productModel->countAll();
        $products = $this->productModel->getPaginated($limit, $offset, $sortColumn, $sortDirection);

        include __DIR__ . '/../views/products/index.php';
    }

    public function create() {
        Auth::requireRole('Admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $quantity = $_POST['quantity'];

            // Server-side validation
            $errors = [];
            if (empty($name)) $errors[] = "Name is required";
            if (!is_numeric($price) || $price <= 0) $errors[] = "Price must be positive number";
            if (!is_numeric($quantity) || $quantity < 0) $errors[] = "Quantity must be non-negative number";

            if (empty($errors)) {
                $this->productModel->create($name, $price, $quantity);
                $_SESSION['toast_message'] = 'Product created successfully.';
                header('Location: /products');
                exit;
            }
        }
        include __DIR__ . '/../views/products/create.php';
    }

    public function edit($id) {
        Auth::requireRole('Admin');
        $product = $this->productModel->getById($id);
        if (!$product) {
            http_response_code(404);
            echo "Product not found";
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $quantity = $_POST['quantity'];

            // Server-side validation
            $errors = [];
            if (empty($name)) $errors[] = "Name is required";
            if (!is_numeric($price) || $price <= 0) $errors[] = "Price must be positive number";
            if (!is_numeric($quantity) || $quantity < 0) $errors[] = "Quantity must be non-negative number";

            if (empty($errors)) {
                $this->productModel->update($id, $name, $price, $quantity);
                $_SESSION['toast_message'] = 'Product updated successfully.';
                header('Location: /products');
                exit;
            }
        }
        include __DIR__ . '/../views/products/edit.php';
    }

    public function delete($id) {
        Auth::requireRole('Admin');
        $this->productModel->delete($id);
        $_SESSION['toast_message'] = 'Product deleted successfully.';
        header('Location: /products');
        exit;
    }

    public function purchase($id) {
        Auth::requireLogin();
        $product = $this->productModel->getById($id);
        if (!$product) {
            http_response_code(404);
            echo "Product not found";
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $quantity = $_POST['quantity'];
            $user = Auth::getCurrentUser();

            // Validation
            $errors = [];
            if (!is_numeric($quantity) || $quantity <= 0) $errors[] = "Quantity must be positive number";
            if ($quantity > $product['quantity_available']) $errors[] = "Not enough quantity available";

            if (empty($errors)) {
                try {
                    $this->productModel->purchase($user['id'], $id, $quantity);
                    $_SESSION['toast_message'] = 'Purchase successful.';
                    header('Location: /products');
                    exit;
                } catch (Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }
        include __DIR__ . '/../views/products/purchase.php';
    }
}
?>

<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $host = $_ENV['DB_HOST'];
        $db = $_ENV['DB_NAME'];
        $user = $_ENV['DB_USER'];
        $pass = $_ENV['DB_PASS'];
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    // CRUD operations for products
    public function getAllProducts() {
        $stmt = $this->pdo->query("SELECT * FROM products");
        return $stmt->fetchAll();
    }

    public function countAllProducts() {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM products");
        $stmt->execute();
        $row = $stmt->fetch();
        return $row ? intval($row['total']) : 0;
    }

    public function getPaginatedProducts($limit, $offset, $sortColumn = 'id', $sortDirection = 'ASC') {
        $allowedSortColumns = ['id', 'name', 'price', 'quantity_available'];
        $allowedSortDirections = ['ASC', 'DESC'];

        if (!in_array($sortColumn, $allowedSortColumns)) {
            $sortColumn = 'id';
        }
        if (!in_array(strtoupper($sortDirection), $allowedSortDirections)) {
            $sortDirection = 'ASC';
        }

        $sql = "SELECT * FROM products ORDER BY $sortColumn $sortDirection LIMIT ? OFFSET ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getProductById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createProduct($name, $price, $quantity) {
        $stmt = $this->pdo->prepare("INSERT INTO products (name, price, quantity_available) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $price, $quantity]);
    }

    public function updateProduct($id, $name, $price, $quantity) {
        $stmt = $this->pdo->prepare("UPDATE products SET name = ?, price = ?, quantity_available = ? WHERE id = ?");
        return $stmt->execute([$name, $price, $quantity, $id]);
    }

    public function deleteProduct($id) {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // CRUD for users
    public function getAllUsers() {
        $stmt = $this->pdo->query("SELECT * FROM users");
        return $stmt->fetchAll();
    }

    public function countAllUsers() {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM users");
        $stmt->execute();
        $row = $stmt->fetch();
        return $row ? intval($row['total']) : 0;
    }

    public function getPaginatedUsers($limit, $offset) {
        $stmt = $this->pdo->prepare("SELECT * FROM users LIMIT ? OFFSET ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUserById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getUserByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function createUser($username, $password, $role) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $hashedPassword, $role]);
    }

    public function updateUser($id, $username, $password, $role) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?");
        return $stmt->execute([$username, $hashedPassword, $role, $id]);
    }

    public function deleteUser($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // CRUD for transactions
    public function getAllTransactions() {
        $stmt = $this->pdo->query("SELECT * FROM transactions");
        return $stmt->fetchAll();
    }

    public function countAllTransactions() {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM transactions");
        $stmt->execute();
        $row = $stmt->fetch();
        return $row ? intval($row['total']) : 0;
    }

    public function getPaginatedTransactions($limit, $offset) {
        $stmt = $this->pdo->prepare("SELECT * FROM transactions LIMIT ? OFFSET ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTransactionById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM transactions WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createTransaction($user_id, $product_id, $quantity, $total_price) {
        $stmt = $this->pdo->prepare("INSERT INTO transactions (user_id, product_id, quantity, total_price, transaction_date) VALUES (?, ?, ?, ?, NOW())");
        return $stmt->execute([$user_id, $product_id, $quantity, $total_price]);
    }

    public function updateTransaction($id, $user_id, $product_id, $quantity, $total_price) {
        $stmt = $this->pdo->prepare("UPDATE transactions SET user_id = ?, product_id = ?, quantity = ?, total_price = ? WHERE id = ?");
        return $stmt->execute([$user_id, $product_id, $quantity, $total_price, $id]);
    }

    public function deleteTransaction($id) {
        $stmt = $this->pdo->prepare("DELETE FROM transactions WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Get transactions by user id
    public function getTransactionsByUser($user_id) {
        $stmt = $this->pdo->prepare("SELECT t.*, p.name AS product_name FROM transactions t JOIN products p ON t.product_id = p.id WHERE t.user_id = ? ORDER BY t.transaction_date DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    // Get all transactions with user and product details
    public function getAllTransactionsWithDetails() {
        $stmt = $this->pdo->prepare("SELECT t.*, p.name AS product_name, u.username FROM transactions t JOIN products p ON t.product_id = p.id JOIN users u ON t.user_id = u.id ORDER BY t.transaction_date DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Purchase function
    public function purchaseProduct($user_id, $product_id, $quantity) {
        $this->pdo->beginTransaction();
        try {
            $product = $this->getProductById($product_id);
            if (!$product || $product['quantity_available'] < $quantity) {
                throw new Exception("Insufficient stock");
            }
            $total_price = $product['price'] * $quantity;
            $this->createTransaction($user_id, $product_id, $quantity, $total_price);
            $new_quantity = $product['quantity_available'] - $quantity;
            $this->updateProduct($product_id, $product['name'], $product['price'], $new_quantity);
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
?>

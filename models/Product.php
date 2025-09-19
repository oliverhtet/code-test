<?php

require_once __DIR__ . '/../config/database.php';

class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        return Database::getInstance()->getAllProducts();
    }

    public function countAll() {
        return Database::getInstance()->countAllProducts();
    }

    public function getPaginated($limit, $offset, $sortColumn = 'id', $sortDirection = 'ASC') {
        return Database::getInstance()->getPaginatedProducts($limit, $offset, $sortColumn, $sortDirection);
    }

    public function getById($id) {
        return Database::getInstance()->getProductById($id);
    }

    public function create($name, $price, $quantity) {
        return Database::getInstance()->createProduct($name, $price, $quantity);
    }

    public function update($id, $name, $price, $quantity) {
        return Database::getInstance()->updateProduct($id, $name, $price, $quantity);
    }

    public function delete($id) {
        return Database::getInstance()->deleteProduct($id);
    }

    public function purchase($user_id, $product_id, $quantity) {
        return Database::getInstance()->purchaseProduct($user_id, $product_id, $quantity);
    }
}
?>

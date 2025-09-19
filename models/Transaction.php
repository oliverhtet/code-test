<?php

require_once __DIR__ . '/../config/database.php';

class Transaction {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        return Database::getInstance()->getAllTransactions();
    }

    public function getAllWithDetails() {
        return Database::getInstance()->getAllTransactionsWithDetails();
    }

    public function countAll() {
        return Database::getInstance()->countAllTransactions();
    }

    public function getPaginated($limit, $offset) {
        return Database::getInstance()->getPaginatedTransactions($limit, $offset);
    }

    public function getById($id) {
        return Database::getInstance()->getTransactionById($id);
    }

    public function create($user_id, $product_id, $quantity, $total_price) {
        return Database::getInstance()->createTransaction($user_id, $product_id, $quantity, $total_price);
    }

    public function update($id, $user_id, $product_id, $quantity, $total_price) {
        return Database::getInstance()->updateTransaction($id, $user_id, $product_id, $quantity, $total_price);
    }

    public function delete($id) {
        return Database::getInstance()->deleteTransaction($id);
    }

    public function getByUserId($user_id) {
        return Database::getInstance()->getTransactionsByUser($user_id);
    }
}
?>

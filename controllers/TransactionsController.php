<?php

require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../helpers/Auth.php';

class TransactionsController {
    private $transactionModel;

    public function __construct() {
        $this->transactionModel = new Transaction();
    }

    public function user() {
        if (!Auth::isLoggedIn()) {
            header('Location: /login');
            exit;
        }

        $user = Auth::getCurrentUser();
        $transactions = $this->transactionModel->getByUserId($user['id']);

        require_once __DIR__ . '/../views/transactions/user.php';
    }

    public function admin() {
        if (!Auth::isLoggedIn() || !Auth::hasRole('Admin')) {
            header('Location: /login');
            exit;
        }

        $transactions = $this->transactionModel->getAllWithDetails();

        include __DIR__ . '/../views/transactions/admin.php';
    }
}
?>

<?php

require_once __DIR__ . '/../helpers/Auth.php';

class AuthMiddleware {
    public static function checkAuth() {
        Auth::requireLogin();
    }

    public static function checkAdmin() {
        Auth::requireRole('Admin');
    }

    public static function checkUser() {
        Auth::requireRole('User');
    }
}
?>

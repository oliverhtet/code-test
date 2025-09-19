<?php

require_once __DIR__ . '/../config/database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        return Database::getInstance()->getAllUsers();
    }

    public function countAll() {
        return Database::getInstance()->countAllUsers();
    }

    public function getPaginated($limit, $offset) {
        return Database::getInstance()->getPaginatedUsers($limit, $offset);
    }

    public function getById($id) {
        return Database::getInstance()->getUserById($id);
    }

    public function getByUsername($username) {
        return Database::getInstance()->getUserByUsername($username);
    }

    public function create($username, $password, $role) {
        return Database::getInstance()->createUser($username, $password, $role);
    }

    public function update($id, $username, $password, $role) {
        return Database::getInstance()->updateUser($id, $username, $password, $role);
    }

    public function delete($id) {
        return Database::getInstance()->deleteUser($id);
    }

    public function authenticate($username, $password) {
        $user = $this->getByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
?>

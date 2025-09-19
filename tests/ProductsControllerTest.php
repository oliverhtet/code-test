<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../controllers/ProductsController.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/User.php';

class ProductsControllerTest extends TestCase {
    private $controller;

    protected function setUp(): void {
        $this->controller = new ProductsController();
    }

    public function testIndex() {
        // Test that index method loads products without error
        ob_start();
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/products';
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = 'testuser';
        $_SESSION['role'] = 'User';

        $this->controller->index();
        $output = ob_get_clean();
        $this->assertStringContainsString('Products', $output);
    }

    public function testCreateProductValidation() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST = ['name' => '', 'price' => -1, 'quantity' => -5];
        $_SESSION['role'] = 'Admin';

        ob_start();
        $this->controller->create();
        $output = ob_get_clean();

        $this->assertStringContainsString('Name is required', $output);
        $this->assertStringContainsString('Price must be positive number', $output);
        $this->assertStringContainsString('Quantity must be non-negative number', $output);
    }

    public function testPurchaseInsufficientQuantity() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST = ['quantity' => 1000];
        $_SESSION['user_id'] = 1;
        $_SESSION['role'] = 'User';

        // Mock product with limited quantity
        $productModel = $this->createMock(Product::class);
        $productModel->method('getById')->willReturn(['id' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantity_available' => 5]);
        $this->controller->productModel = $productModel;

        ob_start();
        $this->controller->purchase(1);
        $output = ob_get_clean();

        $this->assertStringContainsString('Not enough quantity available', $output);
    }
}
?>

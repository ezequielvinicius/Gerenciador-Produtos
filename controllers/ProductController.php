<?php
require_once __DIR__ . '/../models/ProductModel.php';

class ProductController {
    private $model;

    public function __construct() {
        $this->model = new ProductModel();
    }

    public function index() {
        $products = $this->model->getAllProducts();
        include __DIR__ . '/../views/list.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $quantity = $_POST['quantity'];
            $price = $_POST['price'];
            $this->model->addProduct($name, $description, $quantity, $price);
            header('Location: index.php');
            exit;
        }
        include __DIR__ . '/../views/add.php';
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $quantity = $_POST['quantity'];
            $price = $_POST['price'];
            $this->model->updateProduct($id, $name, $description, $quantity, $price);
            header('Location: index.php');
            exit;
        }
        $product = $this->model->getProductById($id);
        include __DIR__ . '/../views/edit.php';
    }

    public function delete($id) {
        $this->model->deleteProduct($id);
        header('Location: index.php');
        exit;
    }
}
?>
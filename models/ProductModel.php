<?php
require_once __DIR__ . '/../config/database.php';

class ProductModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAllProducts() {
        $stmt = $this->db->query("SELECT * FROM products");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result : null;
    }

    public function addProduct($name, $description, $quantity, $price) {
        $stmt = $this->db->prepare("INSERT INTO products (name, description, quantity, price) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$name, $description, $quantity, $price]);
    }

    public function updateProduct($id, $name, $description, $quantity, $price) {
        $stmt = $this->db->prepare("UPDATE products SET name = ?, description = ?, quantity = ?, price = ? WHERE id = ?");
        return $stmt->execute([$name, $description, $quantity, $price, $id]);
    }

    public function deleteProduct($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
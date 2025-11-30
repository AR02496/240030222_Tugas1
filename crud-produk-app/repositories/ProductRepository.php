<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';

class ProductRepository {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }
//TTD Putra
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM products ORDER BY id DESC");
        $products = [];
        while ($row = $stmt->fetch()) {
            $products[] = new Product($row);
        }
        return $products;
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        return $data ? new Product($data) : null;
    }

    public function create(Product $product) {
        $stmt = $this->pdo->prepare("INSERT INTO products (name, category, price, stock, image_path, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$product->name, $product->category, $product->price, $product->stock, $product->image_path, $product->status]);
        return $this->pdo->lastInsertId();
    }

    public function update(Product $product) {
        $stmt = $this->pdo->prepare("UPDATE products SET name = ?, category = ?, price = ?, stock = ?, image_path = ?, status = ? WHERE id = ?");
        $stmt->execute([$product->name, $product->category, $product->price, $product->stock, $product->image_path, $product->status, $product->id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }
}
?>
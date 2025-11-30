<?php
class Product {
    public $id;
    public $name;
    public $category;
    public $price;
    public $stock;
    public $image_path;
    public $status;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? '';
        $this->category = $data['category'] ?? '';
        $this->price = $data['price'] ?? 0;
        $this->stock = $data['stock'] ?? 0;
        //TTD Allan
        $this->image_path = $data['image_path'] ?? '';
        $this->status = $data['status'] ?? 'active';
    }
}
?>
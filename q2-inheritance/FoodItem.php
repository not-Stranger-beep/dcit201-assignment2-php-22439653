<?php
// Name: Pinto Clifford Tetteh
// ID: 22439653
// Question: 2

require_once "Product.php";

class FoodItem extends Product {
    public function __construct(string $name, float $price, string $sku, private string $expiryDate) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool {
        return $today > $this->expiryDate;
    }

    public function getSummary() {
        return parent::getSummary() . ", Expiry: " . $this->expiryDate;
    }
}
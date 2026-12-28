<?php
// Name: Pinto Clifford Tetteh
// ID: 22439653
// Question: 2

require_once "Product.php";

class ElectronicItem extends Product {
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary() {
        return parent::getSummary() . ", Warranty: " . $this->warrantyMonths . " months";
    }
}
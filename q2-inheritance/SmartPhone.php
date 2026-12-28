<?php
// Name: Pinto Clifford Tetteh
// ID: 22439653
// Question: 2

require_once "ElectronicItem.php";

class SmartPhone extends ElectronicItem {
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary() {
        return parent::getSummary() . ", Storage: " . $this->storageGb . " GB";
    }
}
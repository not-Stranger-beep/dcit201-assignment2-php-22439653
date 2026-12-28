<?php
// Name: Pinto Clifford Tetteh
// ID: 22439653
// Question: 2

class Product {
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku() {
        return $this->sku;
    }

    public function getPrice() {
        return $this->price;
    }

    public function getSummary() {
        return $this->name . " (" . $this->sku . ") - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent) {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be between 0 and 100");
        }
        $this->price = $this->price - ($this->price * $percent / 100);
    }
}
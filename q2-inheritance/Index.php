<?php
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = "2026-12-27";

$food1 = new FoodItem("Milk 1L", 25.00, "FD-001", "2025-05-10");
$food2 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-002", "2027-08-20");

$electronic = new ElectronicItem("Electric Kettle", 180.00, "EL-001", 12);

$phone = new SmartPhone("iPhone 13", 6500.00, "SP-001", 24, 128);

echo $food1->getSummary() . "<br>";
echo "Food 1 expired? " . ($food1->isExpired($today) ? "Yes" : "No") . "<br><br>";

echo $food2->getSummary() . "<br>";
echo "Food 2 expired? " . ($food2->isExpired($today) ? "Yes" : "No") . "<br><br>";

echo $electronic->getSummary() . "<br><br>";

echo $phone->getSummary() . "<br><br>";

$phone->applyDiscount(10);
echo "After 10% discount:<br>";
echo $phone->getSummary() . "<br><br>";

echo "Is phone a Product? " . ($phone instanceof Product ? "Yes" : "No") . "<br>";
echo "Direct parent of SmartPhone: " . get_parent_class($phone) . "<br>";
echo "Direct parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "<br>";
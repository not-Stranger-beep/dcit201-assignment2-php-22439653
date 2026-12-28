<?php
// Name: Clifford
// Student ID: 22439653
// Question 3

require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200;
$totalFees = 0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees = $totalFees + $method->getFee($amount);
}

echo "Total fees: GHS " . number_format($totalFees, 2) . "\n";

try {
    $badNumber = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}
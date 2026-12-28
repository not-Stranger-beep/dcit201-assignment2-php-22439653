<?php
// Name: Clifford
// Student ID: 22439653
// Question 3

require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        return "Card ending " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 2.5 / 100;
    }
}
<?php
// Name: Clifford
// Student ID: 22439653
// Question 3

require_once "Network.php";
require_once "PaymentMethod.php";

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (strlen($phone) != 10 || $phone[0] != "0" || !ctype_digit($phone)) {
            throw new InvalidArgumentException("Invalid phone number: " . $phone);
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float
    {
        return $amount * 1 / 100;
    }
}
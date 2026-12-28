<?php
// Name: Clifford
// Student ID: 22439653
// Question 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
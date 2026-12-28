<?php
// Name: Clifford
// Student ID: 22439653
// Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
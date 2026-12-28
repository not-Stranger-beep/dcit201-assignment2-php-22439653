<?php
// Name: Clifford
// Student ID: 22439653
// Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
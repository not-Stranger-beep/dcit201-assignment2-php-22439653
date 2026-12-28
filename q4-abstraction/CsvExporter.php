<?php
// Name: Clifford
// Student ID: 22439653
// Question 4

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
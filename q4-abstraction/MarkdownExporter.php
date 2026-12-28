<?php
// Name: Clifford
// Student ID: 22439653
// Question 4

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";
        $header = $header . "| " . implode(" | ", $columns) . " |\n";
        $line = "|";

        foreach ($columns as $column) {
            $line = $line . " --- |";
        }

        return $header . $line . "\n";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
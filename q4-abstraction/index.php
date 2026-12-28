<?php
// Name: Clifford
// Student ID: 22439653
// Question 4

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

$rows = [
    ["Name" => "Ama", "ID" => "1001", "Score" => 85],
    ["Name" => "Kofi", "ID" => "1002", "Score" => 72],
    ["Name" => "Esi", "ID" => "1003", "Score" => 90]
];

$csv = new CsvExporter("Lab Scores", "2026-12-28");
$markdown = new MarkdownExporter("Lab Scores", "2026-12-28");

echo $csv->export($rows) . "\n";
echo $markdown->export($rows) . "\n";

echo "Saved: " . saveReport($csv, $rows, "lab_scores") . "\n";
echo "Saved: " . saveReport($markdown, $rows, "lab_scores") . "\n";

try {
    $report = new ReportExporter("Lab Scores", "2026-12-28");
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
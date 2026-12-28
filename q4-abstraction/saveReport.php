<?php
// Name: Clifford
// Student ID: 22439653
// Question 4

require_once "Exportable.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $fileName = $basename . "." . $e->getFileExtension();
    file_put_contents($folder . "/" . $fileName, $e->export($rows));

    return "output/" . $fileName;
}
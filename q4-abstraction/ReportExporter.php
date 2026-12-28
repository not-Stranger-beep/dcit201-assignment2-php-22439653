<?php
// Name: Clifford
// Student ID: 22439653
// Question 4

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\nRecords: " . $count . "\n" . $this->stamp($this->date) . "\n";
    }

    final public function export(array $rows): string
    {
        $columns = array_keys($rows[0]);
        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output = $output . $this->formatRow($row);
        }

        $output = $output . $this->formatFooter(count($rows));
        return $output;
    }
}
<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 4 SOLUTION
declare(strict_types=1);
require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        // Escape quotation marks and wrap values in quotes
        $values = array_map(function ($value) {
            return '"' . str_replace('"', '""', (string)$value) . '"';
        }, array_values($row));

        return implode(",", $values);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
<?php
declare(strict_types=1);

// Name: Boahene Gad
// Student ID: 22472010
// Question 4: Abstraction (CsvExporter Class)

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(static fn(mixed $v): string => (string) $v, $row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
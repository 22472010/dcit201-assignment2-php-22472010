<?php
declare(strict_types=1);

// Name: Boahene Gad
// Student ID: 22472010
// Question 4: Abstraction (MarkdownExporter Class)

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $titleLine = "# {$this->title}\n\n";
        $headerLine = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $titleLine . $headerLine . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(static fn(mixed $v): string => (string) $v, $row)) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
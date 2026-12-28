<?php
declare(strict_types=1);

// Name: Boahene Gad
// Student ID: 22472010
// Question 4: Abstraction (Test Program)

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

/** @param array<int, array<string, mixed>> $rows */
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows) . "\n");

    return $path;
}

$rows = [
    ['Student ID' => '22472010', 'Name' => 'Boahene Gad', 'Score' => 84.5, 'Grade' => 'A'],
    ['Student ID' => '22472011', 'Name' => 'Ama Mensah', 'Score' => 76.0, 'Grade' => 'B+'],
    ['Student ID' => '22472012', 'Name' => 'Kofi Boateng', 'Score' => 62.0, 'Grade' => 'C'],
];

$date = '2026-12-28';
$csvExporter = new CsvExporter('DCIT 201 Lab Scores', $date);
$mdExporter = new MarkdownExporter('DCIT 201 Lab Scores', $date);

echo "--- CSV Export ---\n";
echo $csvExporter->export($rows) . "\n\n";

echo "--- Markdown Export ---\n";
echo $mdExporter->export($rows) . "\n\n";

$csvPath = saveReport($csvExporter, $rows, 'lab_scores');
$mdPath = saveReport($mdExporter, $rows, 'lab_scores');

echo "--- Saved Files ---\n";
echo "CSV saved to: {$csvPath}\n";
echo "Markdown saved to: {$mdPath}\n";

echo "\n--- Testing Abstract Class Instantiation ---\n";
try {
    new ReportExporter('Test', $date);
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . "\n";
}
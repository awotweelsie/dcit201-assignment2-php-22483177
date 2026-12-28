<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 4: Abstraction - test program

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Addo, Yaw', 'Score' => 18],
    ['Student ID' => '10000002', 'Name' => 'Tetteh, Naa', 'Score' => 15],
    ['Student ID' => '10000003', 'Name' => 'Sarpong, Kwame', 'Score' => 20],
];

$exporters = [
    new CsvExporter('Lab 3 Scores', '2026-12-28'),
    new MarkdownExporter('Lab 3 Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo '=== ' . $exporter::class . " ===\n";
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab3-report') . "\n\n";
}

try {
    new ReportExporter('Lab 3 Scores', '2026-12-28');
} catch (Error $e) {
    echo "Not allowed: {$e->getMessage()}\n";
}

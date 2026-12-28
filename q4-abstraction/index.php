<?php
// Afrane Osborn | 22483938 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student' => 'Afrane Osborn', 'score' => 92],
    ['student' => 'Samuel Esiedu', 'score' => 88],
    ['student' => 'Ama Mensah', 'score' => 81],
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-28');
$md = new MarkdownExporter('Lab 1 Scores', '2026-12-28');

echo $csv->export($rows) . "\n\n";
echo $md->export($rows) . "\n\n";

echo "Saved CSV: " . saveReport($csv, $rows, 'lab1-scores') . "\n";
echo "Saved MD: " . saveReport($md, $rows, 'lab1-scores') . "\n";

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Throwable $e) {
    echo "Abstract instantiation blocked: {$e->getMessage()}\n";
}
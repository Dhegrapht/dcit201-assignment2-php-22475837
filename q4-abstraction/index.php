<?php

declare(strict_types=1);

require __DIR__ . '/Exportable.php';
require __DIR__ . '/Timestampable.php';
require __DIR__ . '/ReportExporter.php';
require __DIR__ . '/CsvExporter.php';
require __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir)) {
        mkdir($outputDir);
    }

    $path = "{$outputDir}/{$basename}.{$e->getFileExtension()}";

    file_put_contents($path, $e->export($rows));

    return $path;
}

$rows = [
    ['Name' => 'Ama', 'Course' => 'DCIT 201', 'Score' => 85],
    ['Name' => 'Kojo', 'Course' => 'DCIT 201', 'Score' => 72],
    ['Name' => 'Efua', 'Course' => 'DCIT 201', 'Score' => 90],
];

$csv = new CsvExporter('Lab Scores', '2026-12-27');
$md = new MarkdownExporter('Lab Scores', '2026-12-27');

echo "--- CSV ---\n";
echo $csv->export($rows) . "\n\n";

echo "--- Markdown ---\n";
echo $md->export($rows) . "\n\n";

echo saveReport($csv, $rows, 'scores') . "\n";
echo saveReport($md, $rows, 'scores') . "\n\n";

try {
    new ReportExporter('Test', '2026-12-27');
} catch (\Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

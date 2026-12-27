<?php
// Name: Odai Edmond Nii Afotey Student ID: 22453617 Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['ID' => '11012345', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '11023456', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '11034567', 'Name' => 'Efua Sam', 'Score' => 64],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

// ReportExporter is abstract and cannot be instantiated directly.
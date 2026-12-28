<?php
declare(strict_types=1);
// Samuel Nartey Amewuga - 22446701 - Question 4
require 'Exporter.php';
$rows = [
    ['studentId'=>'22446701','name'=>'Samuel','score'=>85],
    ['studentId'=>'22446702','name'=>'Ama','score'=>78],
    ['studentId'=>'22446703','name'=>'Kwame','score'=>64],
];
$csv = new CsvExporter('Lab Scores', '2026-12-28');
$md = new MarkdownExporter('Lab Scores', '2026-12-28');
echo $csv->export($rows) . "\n\n" . $md->export($rows) . "\n";
echo "Saved: " . saveReport($csv, $rows, 'lab-scores') . "\n";
echo "Saved: " . saveReport($md, $rows, 'lab-scores') . "\n";
try { $x = new ReportExporter('Test', '2026-12-28'); } catch (Throwable $e) { echo "Abstract blocked: {$e->getMessage()}\n"; }

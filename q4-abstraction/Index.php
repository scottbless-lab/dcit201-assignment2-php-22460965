<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 4 SOLUTION
declare(strict_types=1);
require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

$rows = [
    ["Student ID" => "22460988","Name" =>"Blessing Scott","Programming" => 85, "Database" => 90],
    ["Student ID" => "22460989","Name" =>"John Prah","Programming" => 98, "Database" => 82],
    ["Student ID" => "22460990","Name" =>"Cephas Yawson","Programming" => 92, "Database" => 84]
];

$date = date("Y-m-d");
$csv = new CsvExporter("Student Lab Scores", $date);
$markdown = new MarkdownExporter("Student Lab Scores", $date);


echo "========== CSV REPORT ==========\n\n";
echo $csv->export($rows);
echo "\n\n";

echo "========== MARKDOWN REPORT ==========\n\n";
echo $markdown->export($rows);
echo "\n\n";



$csvFile = saveReport($csv, $rows, "Student Scores");
$markdownFile = saveReport($markdown, $rows, "Student Scores");

echo "========== SAVED FILES ==========\n";
echo "CSV File: " . $csvFile . "\n";
echo "Markdown File: " . $markdownFile . "\n";


echo "\n========== ABSTRACT CLASS TEST ==========\n";
try {
    $test = new ReportExporter("Test Report", $date);
}
catch (Throwable $e) {
    echo "Error: ReportExporter cannot be instantiated directly.\n";
    echo "Reason: " . $e->getMessage() . "\n";
}
<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 4 SOLUTION
declare(strict_types=1);
function saveReport(Exportable $e, array $rows,string $basename): string {
    if (!is_dir("output")) {
        mkdir("output", 0777, true);
    }

    $extension = $e->getFileExtension();

    $filepath = "output/" . $basename . "." . $extension;

    file_put_contents($filepath, $e->export($rows));
    return $filepath;
}
<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 4 SOLUTION
declare(strict_types=1);
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

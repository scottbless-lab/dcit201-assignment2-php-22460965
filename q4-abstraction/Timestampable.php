<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 4 SOLUTION
declare(strict_types=1);
trait Timestampable
{
    public function stamp(string $date): string{
        return "It was generated on " . $date;
    }
}
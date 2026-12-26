<?php
declare(strict_types=1);
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 1 SOLUTION
class StudentRecord {

    public readonly string $studentId;
    private string $name;
    private array $scores = [];

    public function __construct(string $studentId, string $name){

        if (strlen($studentId) != 8 || !ctype_digit($studentId)){
            throw new InvalidArgumentException("Student ID must contain exactly 8 digits.");
        }

        $this->studentId = $studentId;
        $this->setName($name);
    }

    public function setName(string $name): void{
        $name = trim($name);

        if (empty($name)){
            throw new InvalidArgumentException("The student name shouldn't be empty");
        }

        $this->name = $name;
    }

    public function getName(): string{
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool{

        if (strlen($courseCode) != 8 ||
            substr($courseCode, 0, 4) != strtoupper(substr($courseCode, 0, 4)) ||
            !ctype_alpha(substr($courseCode, 0, 4)) ||
            $courseCode[4] != " " ||
            !ctype_digit(substr($courseCode, 5, 3))) {

            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)){
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    public function getScore(string $courseCode): ?float{
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int{
        return count($this->scores);
    }

    public function getAverage(): float{
        if (count($this->scores) === 0){
            return 0;
        }
        return round(
            array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string {

        if (!array_key_exists($courseCode, $this->scores)) {
            return "N/A";
        }

        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}

?>
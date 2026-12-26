<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 4 SOLUTION
declare(strict_types=1);
require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable{
    use Timestampable;
    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date){
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string{
        return "\nTotal records: " . $count . "\n"
            . $this->stamp($this->date);
    }

    final public function export(array $rows): string{
        if (empty($rows)) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }


        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}

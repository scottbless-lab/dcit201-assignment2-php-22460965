<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 2 SOLUTION
declare(strict_types=1);
require_once "Product.php";
class foodItem extends Product{
    private string $expireDate;
    public function __construct(string $name,float $price,string $sku,string $expireDate){
        parent::__construct($name, $price, $sku);
        $date = DateTime::createFromFormat('!Y-m-d', $expireDate);

        if (!$date || $date->format('Y-m-d') !== $expireDate || DateTime::getLastErrors() !== false && DateTime::getLastErrors() !== [  'warning_count' => 0, 'warnings' => [], 'error_count' => 0,'errors' => []]){
            throw new InvalidArgumentException(
                "Expiry date must be in Year-Month-Day(Y-m-d) format. Example: 2029-12-12"
            );
        }

        $this->expireDate = $expireDate;
    }
public function isExpired(string $today): bool
{
return $this->expireDate < $today;
}

public function getSummary(){
    return parent::getSummary() . "| The Expiry Date:" .$this->expireDate;
}

}
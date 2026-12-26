<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 2 SOLUTION
declare(strict_types=1);
require_once "ElectronicItem.php";
class SmartPhone extends ElectronicItem{
    protected string $storage;
    public function __construct(string $name,float $price,string $sku,int $warrantMonths,string $storage){
        parent::__construct($name,$price,$sku,$warrantMonths);
        $this->storage = $storage;
    }
    public function getSummary(){
        return parent::getSummary() .  " | Storage Size: " .$this->storage."GB";
}

}
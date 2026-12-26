<?php

//SCOTT BLESSING YAWSON
//22460965
//QUESTION 2 SOLUTION
declare(strict_types=1);
require_once "Product.php";
class ElectronicItem extends Product{
    protected int $warrantMonths;

    public function __construct(string $name,float $price,string $sku,int $warrantMonths){

        parent::__construct($name,$price,$sku);
        $this->warrantMonths = $warrantMonths;
    }

    public function getSummary(){
        return parent:: getSummary() . "Warranty: " . $this->warrantMonths;
    }

}
<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 2 SOLUTION
declare(strict_types=1);
class Product{
    protected string $name;
    protected float $price;
    private string $sku;

    public function __construct(string $name,float $price,string $sku){
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }

    public final function getSku(){
        return $this->sku;
    }
    public function getPrice(){
        return $this->price;
    }
    public function getSummary(){
        return "Name: " . $this->name;
        return "SKU: " . $this->sku;
        return "Price: " . $this->price;

    }

    public function applyDiscount(float $percent){
        if ($percent < 0 || $percent > 100){
            throw new InvalidArgumentException("The Discount percent must be in the range of 0-100 inclusive!");
        }
        $this->price -= $this->price * ($percent/100);
    }
}
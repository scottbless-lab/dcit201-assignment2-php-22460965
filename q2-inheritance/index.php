<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 2 SOLUTION
declare(strict_types=1);
require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";
$today = date("Y-m-d");

echo "===========CAMPUS SHOP PRODUCTS=========="."\n";
$foodItem1 = new FoodItem("Sugar",200.00,"FID-001","2029-12-12");
$foodItem2 = new FoodItem("Rice",500.00,"FID-002","2030-02-01");

$electronicGadget1 = new ElectronicItem("HP Laptop",3500.00,"ELG-001",6);
$electronicGadget2 = new ElectronicItem("Iron",150.00,"ELG-002",3);

$phone1 =new SmartPhone("Techo",2000.00,"SMP-001",5,"256");
$phone2 =new SmartPhone("Samsung Galaxy",3000.00,"SMP-002",10,"256");

echo "========FOODS ITEMS======="."\n";
echo $foodItem1->getSummary() . "\n";
echo $foodItem2->getSummary() . "\n";

echo "========ELECTRONIC GADGETS======="."\n";
echo $electronicGadget1->getSummary() . "\n";
echo $electronicGadget2->getSummary() . "\n";

echo "========SMARTPHONE AVAILABLE======="."\n";
echo $phone1->getSummary() . "\n";
echo $phone2->getSummary() . "\n";

echo "=============EXPIRY DATE========="."\n";
echo "Sugar expired?";
var_dump($foodItem1->isExpired($today));

echo "Rice expired?";
var_dump($foodItem2->isExpired($today));

echo "========DISCOUNT========"."\n";
$phone1->applyDiscount(25.00);
echo $phone1->getSummary()."\n";

echo "=====INHERITANCE TEST======="."\n";
echo "A smartphone is a product";
var_dump($phone1 instanceof Product);

echo "A smartphone is also an elctronic gadget";
var_dump($phone2 instanceof ElectronicItem);




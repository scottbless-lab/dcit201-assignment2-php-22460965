<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 3 SOLUTION
declare(strict_types=1);
interface PaymentMethod
{
 public function getName():string;
 public function getFee(float $amount):float;

}
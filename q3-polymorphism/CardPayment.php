<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 3 SOLUTION
declare(strict_types=1);
require_once "PaymentMethod.php";
class CardPayment implements PaymentMethod{
    public function __construct(private string $cardNumber){

    }
    public function getName(): string {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float {
        return $amount * 0.025;
    }


}
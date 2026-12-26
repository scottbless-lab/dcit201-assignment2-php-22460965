<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 3 SOLUTION
declare(strict_types=1);
require_once "PaymentMethod.php";
class CashPayment implements PaymentMethod{
    public function getName(): string{
        return "CASH";

    }

    public function getFee(float $amount):float{
        return 0;
        }


}
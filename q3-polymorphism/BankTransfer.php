<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 3 SOLUTION
declare(strict_types=1);
require_once "PaymentMethod.php";
class BankTransfer implements PaymentMethod{
    private string $bankName;
    public function __construct(string $bankName){
        $this->bankName = $bankName;
}


    public function getName():string{
        return$this->bankName. "Bank Transfer";
    }

    public function getFee(float $amount):float{
        return 3.50;
    }

}
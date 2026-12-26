<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 3 SOLUTION
declare(strict_types=1);
require_once "PaymentMethod.php";
require_once "Network.php";

class MobileMoney implements PaymentMethod{
    private Network $network;
    private string $phone;
    public function __construct(Network $network, string $phone){
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Invalid phone number");
        }

        $this->network = $network;
        $this->phone = $phone;
    }
    public function getName(): string{
        return $this->network->value;
    }
    public function getFee(float $amount): float{
        return $amount * 0.01;
    }
}
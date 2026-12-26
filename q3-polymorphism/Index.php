<?php
//SCOTT BLESSING YAWSON
//22460965
//QUESTION 3 SOLUTION
declare(strict_types=1);
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "Network.php";

function Checkout(PaymentMethod $method,float $amount):string{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Amount: GHS " . number_format($amount, 2) . "\nPayment Method: " . $method->getName() . "\nFee: GHS " . number_format($fee, 2) . "\nTotal: GHS " . number_format($total, 2);

}
$mobile = new MobileMoney(Network::MTN, "0241234567");
$card = new CardPayment("35473974793764354");
$cash = new CashPayment();
$bank = new BankTransfer("GCB");

echo checkout($mobile, 500) . "\n\n";
echo checkout($card, 1060) . "\n\n";
echo checkout($cash, 4900) . "\n\n";
echo checkout($bank, 100000);
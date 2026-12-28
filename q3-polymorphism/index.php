<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 3: Polymorphism - test program

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;
$methods = [
    new MobileMoney(Network::Telecel, '0201234567'),
    new CardPayment('4242424242424242'),
    new CashPayment(),
    new BankTransfer('Ecobank'),
];

$fees = [];
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $fees[] = $method->getFee($amount);
}
printf("All fees together: GHS %.2f\n", array_sum($fees));

echo "\nInvalid mobile money numbers\n";
foreach (['1234567890', '02012'] as $phone) {
    try {
        new MobileMoney(Network::MTN, $phone);
    } catch (InvalidArgumentException $e) {
        echo "Rejected: {$e->getMessage()}\n";
    }
}

<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 3: Polymorphism - checkout function

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return sprintf(
        "%s\n  Amount: GHS %.2f\n  Fee:    GHS %.2f\n  Total:  GHS %.2f\n",
        $method->getName(),
        $amount,
        $fee,
        $amount + $fee
    );
}

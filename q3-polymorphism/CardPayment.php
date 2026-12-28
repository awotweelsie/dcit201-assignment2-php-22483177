<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 3: Polymorphism - CardPayment class

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private const FEE_RATE = 0.025;

    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return 'Card **** ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}

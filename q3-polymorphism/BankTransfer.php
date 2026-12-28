<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 3: Polymorphism - BankTransfer class

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    private const FLAT_FEE = 3.50;

    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank transfer from {$this->bankName}";
    }

    public function getFee(float $amount): float
    {
        return self::FLAT_FEE;
    }
}

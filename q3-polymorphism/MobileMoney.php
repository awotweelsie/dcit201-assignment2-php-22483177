<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 3: Polymorphism - MobileMoney class

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    private const FEE_RATE = 0.01;

    public function __construct(
        private Network $network,
        private string $phone
    ) {
        $isValid = strlen($phone) === 10
            && ctype_digit($phone)
            && str_starts_with($phone, '0');

        if (!$isValid) {
            throw new InvalidArgumentException("$phone is not a 10-digit number starting with 0.");
        }
    }

    public function getName(): string
    {
        return "Mobile Money - {$this->network->value} ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}

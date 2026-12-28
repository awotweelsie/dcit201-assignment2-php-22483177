<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 2: Inheritance - FoodItem class

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return new DateTimeImmutable($today) > new DateTimeImmutable($this->expiryDate);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", best before {$this->expiryDate}";
    }
}

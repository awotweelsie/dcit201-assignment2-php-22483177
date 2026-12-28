<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 2: Inheritance - Product class

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        $price = number_format($this->price, 2, '.', '');
        return "{$this->name} ({$this->sku}) - GHS $price";
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('The discount must be from 0 to 100.');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}

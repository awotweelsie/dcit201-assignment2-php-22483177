<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 2: Inheritance - ElectronicItem class

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", warranty: {$this->warrantyMonths} months";
    }
}

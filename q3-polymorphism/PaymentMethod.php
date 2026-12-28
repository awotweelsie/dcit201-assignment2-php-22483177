<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 3: Polymorphism - PaymentMethod interface

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

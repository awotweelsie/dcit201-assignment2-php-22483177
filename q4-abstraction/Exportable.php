<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 4: Abstraction - Exportable interface

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

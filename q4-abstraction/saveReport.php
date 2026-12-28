<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 4: Abstraction - saveReport function

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir(__DIR__ . '/output')) {
        mkdir(__DIR__ . '/output');
    }

    $path = 'output/' . $basename . '.' . $e->getFileExtension();
    file_put_contents(__DIR__ . '/' . $path, $e->export($rows));

    return $path;
}

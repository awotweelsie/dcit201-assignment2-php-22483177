<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 4: Abstraction - CsvExporter class

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $cells = [];
        foreach ($row as $value) {
            $cells[] = $this->quote((string) $value);
        }
        return implode(',', $cells);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    private function quote(string $value): string
    {
        if (str_contains($value, ',') || str_contains($value, '"')) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }
}

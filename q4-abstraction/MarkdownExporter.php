<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 4: Abstraction - MarkdownExporter class

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}";
        $divider = '|' . str_repeat(' --- |', count($columns));

        return "$heading\n\n{$this->formatRow($columns)}\n$divider";
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

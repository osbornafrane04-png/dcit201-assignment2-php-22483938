<?php
// Afrane Osborn | 22483938 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $divider = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return "# {$this->title}\n\n{$header}\n{$divider}";
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_values($row)) . ' |';
    }
}
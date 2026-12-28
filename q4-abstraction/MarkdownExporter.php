<?php

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separatorRow = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return "# {$this->title}\n\n{$headerRow}\n{$separatorRow}";
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
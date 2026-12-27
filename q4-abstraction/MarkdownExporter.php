<?php
// Name: Odai Edmond Nii Afotey Student ID: 22453617 Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0,count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . '\n'
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        return '| '. implode(' | ', $row). ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
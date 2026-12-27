<?php
// Name: Odai Edmond Nii Afotey Student ID: 22453617 Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
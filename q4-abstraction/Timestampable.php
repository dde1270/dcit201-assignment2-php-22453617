<?php
// Name: Odai Edmond Nii Afotey Student ID: 22453617 Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
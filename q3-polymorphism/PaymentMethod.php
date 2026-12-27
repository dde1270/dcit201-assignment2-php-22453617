<?php
// Name: Odai Edmond Nii Afotey Student ID: 22453617 Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
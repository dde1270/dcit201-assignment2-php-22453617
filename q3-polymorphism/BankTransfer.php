<?php
// Name: Odai Edmond Nii Afotey Student ID: 22453617 Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements \PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return 'Bank transfer (' . $this->bankName . ')';
    }

    public function getfee(float $amount): float
    {
        return 3.50;
    }
}
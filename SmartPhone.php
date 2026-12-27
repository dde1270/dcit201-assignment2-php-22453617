<?php
// Name: Odai Edmond Nii Afotey Student ID: 22453617 Question 1
declare(strict_types=1);

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function __toString()
    {
        return parent::getSummary() . ' | Storage: ' . $this->storageGb . 'GB';
    }
}
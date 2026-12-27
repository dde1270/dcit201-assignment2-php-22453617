<?php
// Name: Odai Edmond Nii Afotey Student ID: 22453617 Question 1
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-01');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

$today = date('Y-m-d');
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? ' is expired' : ' is not expired') .PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary(). PHP_EOL;

echo 'Is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;

$class = get_class($phone);
while ($parent = get_parent_class($class)) {
    echo "$class extends $parent" . PHP_EOL;
    $class = $parent;
}
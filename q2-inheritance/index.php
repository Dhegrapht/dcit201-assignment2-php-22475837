<?php

declare(strict_types=1);

require __DIR__ . '/Product.php';
require __DIR__ . '/FoodItem.php';
require __DIR__ . '/ElectronicItem.php';
require __DIR__ . '/SmartPhone.php';

$rice  = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2026-01-10');
$milk  = new FoodItem('Fresh Milk 1L', 15.0, 'FD-002', '2027-06-01');
$tv    = new ElectronicItem('Smart TV 43"', 2500.0, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 1800.0, 'EL-002', 12, 128);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

$today = '2026-12-27';
var_dump($rice->isExpired($today));
var_dump($milk->isExpired($today));

echo "\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n\n";

var_dump($phone instanceof Product);
echo get_parent_class($phone) . "\n";
echo get_parent_class(get_parent_class($phone)) . "\n";
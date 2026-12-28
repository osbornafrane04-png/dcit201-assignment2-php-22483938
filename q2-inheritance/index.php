<?php
// Afrane Osborn | 22483938 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 28.00, 'FD-002', '2026-10-01');
$lamp = new ElectronicItem('Desk Lamp', 150.00, 'EL-010', 12);
$phone = new SmartPhone('Galaxy A55', 4200.00, 'SP-101', 24, 256);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $lamp->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "Rice expired: " . ($rice->isExpired($today) ? 'yes' : 'no') . "\n";
echo "Milk expired: " . ($milk->isExpired($today) ? 'yes' : 'no') . "\n";

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";

echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo "SmartPhone parent: " . get_parent_class($phone) . "\n";
echo "ElectronicItem parent: " . get_parent_class(ElectronicItem::class) . "\n";
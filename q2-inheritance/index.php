<?php
declare(strict_types=1);

// Name: Boahene Gad
// Student ID: 22472010
// Question 2: Inheritance (Test Program)

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$expiredFood = new FoodItem('Milk 1L', 25.00, 'FD-001', '2026-11-15');
$freshFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-002', '2027-06-30');
$blender = new ElectronicItem('Binatone Blender', 350.00, 'EL-010', 12);
$phone = new SmartPhone('Samsung Galaxy A55', 4500.00, 'SP-101', 24, 256);

echo "--- Product Summaries ---\n";
echo $expiredFood->getSummary() . "\n";
echo $freshFood->getSummary() . "\n";
echo $blender->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\n--- Expiry Checks (Today: {$today}) ---\n";
echo "Is Milk expired? " . ($expiredFood->isExpired($today) ? 'Yes' : 'No') . "\n";
echo "Is Rice expired? " . ($freshFood->isExpired($today) ? 'Yes' : 'No') . "\n";

echo "\n--- Applying 10% Discount to SmartPhone ---\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

echo "\n--- Inheritance Hierarchy Checks ---\n";
echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo "SmartPhone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? 'true' : 'false') . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
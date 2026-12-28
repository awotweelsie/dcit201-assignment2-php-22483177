<?php
declare(strict_types=1);

// Name: Elsie Awotwe
// Student ID: 22483177
// Question 2: Inheritance - test program

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$gari = new FoodItem('Gari 2kg', 45.00, 'FD-101', '2027-03-15');
$yoghurt = new FoodItem('Yoghurt 500ml', 22.00, 'FD-102', '2026-12-10');
$fan = new ElectronicItem('Desk Fan', 280.00, 'EL-201', 18);
$phone = new SmartPhone('Nova S5', 3200.00, 'PH-301', 12, 256);

echo "All products\n";
foreach ([$gari, $yoghurt, $fan, $phone] as $product) {
    echo "- {$product->getSummary()}\n";
}

$today = '2026-12-28';
echo "\nExpiry check for $today\n";
echo 'Gari expired? ' . ($gari->isExpired($today) ? 'Yes' : 'No') . "\n";
echo 'Yoghurt expired? ' . ($yoghurt->isExpired($today) ? 'Yes' : 'No') . "\n";

echo "\nPhone with 15% off\n";
$phone->applyDiscount(15);
echo "{$phone->getSummary()}\n";

echo "\nInheritance check\n";
echo 'Is the phone a Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . "\n";
$chain = [];
for ($class = $phone::class; $class !== false; $class = get_parent_class($class)) {
    $chain[] = $class;
}
echo 'Class chain: ' . implode(' > ', $chain) . "\n";

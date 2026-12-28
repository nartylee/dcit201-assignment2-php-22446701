<?php
declare(strict_types=1);
// Samuel Nartey Amewuga - 22446701 - Question 2
require 'Product.php';
$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2026-12-01');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2027-06-01');
$laptop = new ElectronicItem('HP Laptop', 4500, 'EL-001', 12);
$phone = new SmartPhone('Samsung Galaxy A15', 1800, 'EL-002', 24, 128);
foreach ([$rice,$milk,$laptop,$phone] as $p) echo $p->getSummary() . "\n";
echo "Rice expired on 2026-12-28? "; var_dump($rice->isExpired('2026-12-28'));
echo "Milk expired on 2026-12-28? "; var_dump($milk->isExpired('2026-12-28'));
$phone->applyDiscount(10);
echo "Phone after 10% discount: " . $phone->getSummary() . "\n";
echo "Phone instanceof Product? "; var_dump($phone instanceof Product);
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";

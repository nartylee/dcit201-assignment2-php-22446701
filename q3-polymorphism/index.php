<?php
declare(strict_types=1);
// Samuel Nartey Amewuga - 22446701 - Question 3
require 'Payment.php';
$methods = [new MobileMoney(Network::MTN, '0241234567'), new CardPayment('1234567812345678'), new CashPayment(), new BankTransfer('Stanbic Bank')];
$totalFees = 0;
foreach ($methods as $m) { echo checkout($m, 200) . "\n"; $totalFees += $m->getFee(200); }
echo "Total fees: GHS " . number_format($totalFees, 2) . "\n";
try { new MobileMoney(Network::Telecel, '12345'); } catch (Throwable $e) { echo "Invalid number rejected: {$e->getMessage()}\n"; }

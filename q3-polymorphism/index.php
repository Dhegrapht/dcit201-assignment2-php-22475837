<?php

declare(strict_types=1);

require __DIR__ . '/PaymentMethod.php';
require __DIR__ . '/Network.php';
require __DIR__ . '/MobileMoney.php';
require __DIR__ . '/CardPayment.php';
require __DIR__ . '/CashPayment.php';
require __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %.2f | %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4111111111111111'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, 200.0) . "\n";
    $totalFees += $method->getFee(200.0);
}

echo "\nTotal fees across all methods: GHS " . number_format($totalFees, 2) . "\n\n";

try {
    new MobileMoney(Network::Telecel, '123');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

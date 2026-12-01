<?php
// Script 06: User-Defined Functions, Default Args, Return Types, and Scope
declare(strict_types=1);
require_once __DIR__ . '/_layout.php';

$globalPrefix = "[LAB]";

function calculateDiscountedPrice(float $price, float $discountPercent = 10.0): float {
    return $price - ($price * ($discountPercent / 100.0));
}

function trackVisits(): int {
    static $calls = 0;
    $calls++;
    return $calls;
}

function formatMessage(string $msg): string {
    global $globalPrefix;
    return "$globalPrefix $msg";
}

renderScriptLab(
    '06_functions_scope.php',
    '06. Functions & Variable Scope',
    'Typed parameters, default arguments, global variables, and static local state.',
    function (): void {
        echo formatMessage("Discounted price (default 10% on 200): " . calculateDiscountedPrice(200)) . "\n";
        echo formatMessage("Discounted price (25% on 200): " . calculateDiscountedPrice(200, 25)) . "\n";
        echo "Static counter call 1: " . trackVisits() . "\n";
        echo "Static counter call 2: " . trackVisits() . "\n";
        echo "Static counter call 3: " . trackVisits() . "\n";
    },
    '05_foreach_arrays.php',
    '07_strings_math.php'
);

<?php
// Script 02: Operators & Expressions
require_once __DIR__ . '/_layout.php';

renderScriptLab(
    '02_operators_expressions.php',
    '02. Operators & Expressions',
    'Arithmetic, compound assignment, and loose (==) vs strict (===) comparison.',
    function (): void {
        $a = 15;
        $b = 4;

        echo "a = $a, b = $b\n";
        echo "Addition (a + b): " . ($a + $b) . "\n";
        echo "Subtraction (a - b): " . ($a - $b) . "\n";
        echo "Multiplication (a * b): " . ($a * $b) . "\n";
        echo "Division (a / b): " . ($a / $b) . "\n";
        echo "Modulus (a % b): " . ($a % $b) . "\n";
        echo "Exponentiation (a ** 2): " . ($a ** 2) . "\n\n";

        $x = 10;
        $x += 5;
        echo "Compound assignment (\$x += 5): $x\n";

        $num = 5;
        $str = "5";
        echo "5 == '5': " . ($num == $str ? "true" : "false") . "\n";
        echo "5 === '5': " . ($num === $str ? "true" : "false") . "\n";
    },
    '01_variables_types.php',
    '03_conditionals.php'
);

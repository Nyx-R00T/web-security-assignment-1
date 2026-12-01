<?php
// Script 07: Built-in String & Math Functions
require_once __DIR__ . '/_layout.php';

renderScriptLab(
    '07_strings_math.php',
    '07. String & Math Functions',
    'Demonstrates trim(), htmlspecialchars(), explode(), implode(), and PHP math helpers.',
    function (): void {
        $rawInput = "  <script>alert('xss')</script> Web Security Lab  ";
        $trimmed = trim($rawInput);
        $escaped = htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8');

        $csv = "GET,POST,PUT,DELETE";
        $methods = explode(",", $csv);

        echo "Original length: " . strlen($rawInput) . "\n";
        echo "Trimmed: $trimmed\n";
        echo "HTML-escaped: $escaped\n";
        echo "Uppercase: " . strtoupper("php & mysql") . "\n";
        echo "Substring (0, 12): " . substr("Assignment 1 PHP Lab", 0, 12) . "\n";
        echo "Joined methods: " . implode(" | ", $methods) . "\n\n";

        echo "Math examples:\n";
        echo "round(3.14159, 2) = " . round(3.14159, 2) . "\n";
        echo "max(12, 45, 7) = " . max(12, 45, 7) . "\n";
        echo "random_int(1000, 9999) = " . random_int(1000, 9999) . "\n";
    },
    '06_functions_scope.php',
    '08_superglobals_server.php'
);

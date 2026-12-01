<?php
// Script 05: Indexed, Associative, and Multidimensional Arrays with foreach
require_once __DIR__ . '/_layout.php';

renderScriptLab(
    '05_foreach_arrays.php',
    '05. Arrays & foreach Iteration',
    'Indexed, associative, and multidimensional arrays traversed with foreach.',
    function (): void {
        $tools = ["Browser DevTools", "XAMPP", "Burp Suite", "Wappalyzer"];
        echo "Indexed array:\n";
        foreach ($tools as $index => $tool) {
            echo "  [$index] $tool\n";
        }

        $httpHeaders = [
            "Host" => "localhost",
            "User-Agent" => "Mozilla/5.0",
            "Content-Type" => "application/x-www-form-urlencoded",
        ];
        echo "\nAssociative array:\n";
        foreach ($httpHeaders as $header => $value) {
            echo "  $header: $value\n";
        }

        $students = [
            ["name" => "Alice", "track" => "AppSec", "score" => 92],
            ["name" => "Bob", "track" => "PHP", "score" => 85],
        ];
        echo "\nMultidimensional array:\n";
        foreach ($students as $student) {
            echo "  {$student['name']} ({$student['track']}): {$student['score']}\n";
        }
    },
    '04_for_while_loops.php',
    '06_functions_scope.php'
);

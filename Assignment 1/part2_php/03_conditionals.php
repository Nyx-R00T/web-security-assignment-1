<?php
// Script 03: Conditionals (if / elseif / else / switch / ternary / null coalescing)
require_once __DIR__ . '/_layout.php';

renderScriptLab(
    '03_conditionals.php',
    '03. Conditionals & Branching',
    'Uses if/elseif/else, switch, ternary operator, and null-coalescing (??) with optional ?score=95&role=admin.',
    function (): void {
        $score = isset($_GET['score']) ? (int)$_GET['score'] : 84;
        $role = $_GET['role'] ?? 'guest';

        if ($score >= 90) {
            $grade = 'A';
        } elseif ($score >= 80) {
            $grade = 'B';
        } elseif ($score >= 70) {
            $grade = 'C';
        } elseif ($score >= 60) {
            $grade = 'D';
        } else {
            $grade = 'F';
        }

        switch ($role) {
            case 'admin':
                $permission = 'Full administrative access';
                break;
            case 'student':
                $permission = 'Lab submission access';
                break;
            default:
                $permission = 'Read-only guest access';
        }

        $status = ($score >= 60) ? 'PASS' : 'FAIL';

        echo "Score: $score -> Grade: $grade ($status)\n";
        echo "Role: $role -> Permission: $permission\n";
        echo "Tip: Try appending ?score=95&role=admin to the URL.\n";
    },
    '02_operators_expressions.php',
    '04_for_while_loops.php'
);

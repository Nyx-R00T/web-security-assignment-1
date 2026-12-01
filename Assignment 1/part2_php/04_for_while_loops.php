<?php
// Script 04: for, while, and do-while Loops
require_once __DIR__ . '/_layout.php';

renderScriptLab(
    '04_for_while_loops.php',
    '04. Loops (for, while, do-while)',
    'Iteration patterns including break control flow.',
    function (): void {
        echo "1) for loop (multiplication table of 5):\n";
        for ($i = 1; $i <= 5; $i++) {
            echo "  5 x $i = " . (5 * $i) . "\n";
        }

        echo "\n2) while loop (countdown with break):\n";
        $count = 5;
        while ($count > 0) {
            if ($count === 2) {
                echo "  Reached 2 -> breaking early\n";
                break;
            }
            echo "  Count: $count\n";
            $count--;
        }

        echo "\n3) do-while loop (runs at least once):\n";
        $attempt = 1;
        do {
            echo "  Attempt #$attempt\n";
            $attempt++;
        } while ($attempt <= 3);
    },
    '03_conditionals.php',
    '05_foreach_arrays.php'
);

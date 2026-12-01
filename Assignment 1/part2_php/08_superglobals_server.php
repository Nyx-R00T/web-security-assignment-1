<?php
// Script 08: Superglobals ($_SERVER & $_GET)
require_once __DIR__ . '/_layout.php';

renderScriptLab(
    '08_superglobals_server.php',
    '08. Superglobals ($_SERVER & $_GET)',
    'Inspects incoming request metadata exposed by PHP in $_SERVER and $_GET.',
    function (): void {
        $keys = [
            'REQUEST_METHOD',
            'REQUEST_URI',
            'QUERY_STRING',
            'HTTP_HOST',
            'HTTP_USER_AGENT',
            'REMOTE_ADDR',
            'SERVER_SOFTWARE',
            'SCRIPT_NAME',
        ];

        foreach ($keys as $key) {
            $val = $_SERVER[$key] ?? '(not set)';
            echo "$key => $val\n";
        }

        echo "\nCurrent \$_GET parameters:\n";
        print_r($_GET);
    },
    '07_strings_math.php',
    '09_cookies_sessions.php'
);

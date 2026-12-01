<?php
// Script 10: Reusable Validation & Sanitization Helpers
declare(strict_types=1);
require_once __DIR__ . '/_layout.php';

function sanitizeText(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validateUsername(string $username): array {
    $errors = [];
    if (strlen($username) < 3 || strlen($username) > 20) {
        $errors[] = "Username must be between 3 and 20 characters.";
    }
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = "Username may only contain letters, numbers, and underscores.";
    }
    return $errors;
}

renderScriptLab(
    '10_file_form_helpers.php',
    '10. Input Validation & Helper Functions',
    'Server-side validation, regex username checks, and HTML output encoding.',
    function (): void {
        $sampleInputs = [
            ['username' => 'alice_01', 'email' => 'alice@example.com'],
            ['username' => 'ab', 'email' => 'not-an-email'],
            ['username' => '<script>', 'email' => 'bob@test.org'],
        ];

        foreach ($sampleInputs as $entry) {
            $u = $entry['username'];
            $e = $entry['email'];
            $uErrors = validateUsername($u);
            $eValid = isValidEmail($e);

            echo "Testing username='" . sanitizeText($u) . "', email='" . sanitizeText($e) . "':\n";
            echo "  Email valid: " . ($eValid ? "YES" : "NO") . "\n";
            echo empty($uErrors)
                ? "  Username valid: YES\n\n"
                : "  Username errors: " . implode(" ", $uErrors) . "\n\n";
        }
    },
    '09_cookies_sessions.php',
    null
);

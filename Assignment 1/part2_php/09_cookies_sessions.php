<?php
// Script 09: Cookies & Sessions Practice
session_start();
require_once __DIR__ . '/_layout.php';

if (isset($_GET['reset'])) {
    session_unset();
    session_destroy();
    setcookie('lab_theme', '', time() - 3600, '/');
    header("Location: 09_cookies_sessions.php");
    exit;
}

if (!isset($_COOKIE['lab_theme'])) {
    setcookie('lab_theme', 'light', [
        'expires' => time() + 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

$_SESSION['visit_count'] = ($_SESSION['visit_count'] ?? 0) + 1;
$theme = $_COOKIE['lab_theme'] ?? 'light (just set — reload page to send cookie back)';

renderPageStart(
    '09. Cookies & Sessions Practice',
    'hub',
    '09. Cookies & Sessions Practice',
    'Inspect PHPSESSID and HttpOnly cookies across reloads using DevTools or Burp Suite.',
    'PHP Practice Script'
);
?>
<section class="grid-4">
  <div class="stat-card">
    <div class="stat-label">Session Visits</div>
    <div class="stat-value"><?= (int)$_SESSION['visit_count'] ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Cookie: lab_theme</div>
    <div class="stat-value" style="font-size:1rem;"><?= e($theme) ?></div>
  </div>
  <div class="stat-card" style="grid-column: span 2;">
    <div class="stat-label">Session ID (PHPSESSID)</div>
    <div class="stat-value" style="font-size:1rem;"><code><?= e(session_id()) ?></code></div>
  </div>
</section>

<section class="card">
  <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
    <a class="btn" href="09_cookies_sessions.php">Reload Page</a>
    <a class="btn btn-secondary" href="09_cookies_sessions.php?reset=1">Reset Session &amp; Cookie</a>
    <a class="btn btn-secondary" href="08_superglobals_server.php">&larr; Previous</a>
    <a class="btn btn-secondary" href="10_file_form_helpers.php">Next &rarr;</a>
  </div>
</section>
<?php
renderPageEnd();

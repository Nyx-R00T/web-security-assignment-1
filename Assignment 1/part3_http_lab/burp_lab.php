<?php
// Part 3: HTTP Request/Response & Burp Suite Interception Lab (PHP version)
session_start();

if (!isset($_COOKIE['lab_session'])) {
    setcookie('lab_session', bin2hex(random_bytes(8)), [
        'expires' => time() + 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
setcookie('user_pref', 'theme=light', time() + 3600, '/');
header('X-Lab-Mode: burp-interception-practice');
header('Cache-Control: no-store');

function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

$headers = [];
if (function_exists('getallheaders')) {
    $headers = getallheaders();
} else {
    foreach ($_SERVER as $k => $v) {
        if (str_starts_with($k, 'HTTP_')) {
            $name = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($k, 5)))));
            $headers[$name] = $v;
        }
    }
    if (isset($_SERVER['CONTENT_TYPE'])) {
        $headers['Content-Type'] = $_SERVER['CONTENT_TYPE'];
    }
}

$rawBody = file_get_contents('php://input');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Part 3: Burp Suite HTTP Lab</title>
  <link rel="stylesheet" href="../assets/theme.css">
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="../index.html">
        <span class="brand-icon">A1</span>
        <span>Part 3 — HTTP &amp; Burp Suite Lab</span>
      </a>
      <nav class="nav-links">
        <a href="../index.html">Portal</a>
        <a href="../part1_html/01_profile_lists.html">Part 1: HTML</a>
        <a href="../part2_php/index.php">Part 2: PHP</a>
        <a href="burp_lab.php" class="active">Burp Lab</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="hero">
      <span class="badge">HTTP Request &amp; Response Telemetry</span>
      <h1>Burp Suite Interception Target</h1>
      <p>
        Intercept requests in Burp Proxy, tamper with GET/POST parameters in real time, observe <code>Set-Cookie</code> / <code>PHPSESSID</code>,
        and analyze <code>User-Agent</code> and <code>Content-Type</code> headers.
      </p>
    </section>

    <section class="grid-4">
      <div class="stat-card">
        <div class="stat-label">HTTP Method</div>
        <div class="stat-value"><?= e($method) ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Content-Type</div>
        <div class="stat-value" style="font-size:0.95rem;"><?= e((string)($headers['Content-Type'] ?? '(none)')) ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Cookies Received</div>
        <div class="stat-value"><?= count($_COOKIE) ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">PHPSESSID</div>
        <div class="stat-value" style="font-size:0.85rem;"><code><?= e(session_id()) ?></code></div>
      </div>
    </section>

    <div class="grid-2">
      <section class="card">
        <span class="badge">Exercise 1</span>
        <h2 style="margin-top:0.5rem;">GET Parameter Tampering</h2>
        <p>Enable Burp <strong>Intercept ON</strong>, submit, and alter <code>item</code> or <code>discount</code> before forwarding.</p>
        <form action="burp_lab.php" method="GET">
          <div class="form-group">
            <label for="item">Item Name</label>
            <input type="text" id="item" name="item" value="security-handbook">
          </div>
          <div class="form-group">
            <label for="discount">Discount (%)</label>
            <input type="number" id="discount" name="discount" value="10" min="0" max="50">
          </div>
          <button type="submit">Send GET Request</button>
        </form>
      </section>

      <section class="card">
        <span class="badge badge-danger">Exercise 2</span>
        <h2 style="margin-top:0.5rem;">POST Hidden Field Tampering</h2>
        <p>Contains hidden <code>price=100</code> and <code>role=standard_user</code>. Intercept the POST body in Burp Proxy to test tampering.</p>
        <form action="burp_lab.php" method="POST">
          <input type="hidden" name="price" value="100">
          <input type="hidden" name="role" value="standard_user">
          <div class="form-group">
            <label for="product">Product</label>
            <input type="text" id="product" name="product" value="Pro Lab Pass" readonly>
          </div>
          <div class="form-group">
            <label for="qty">Quantity</label>
            <input type="number" id="qty" name="quantity" value="1" min="1" max="10">
          </div>
          <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
            <button type="submit">Send POST Checkout</button>
            <button type="button" class="btn btn-secondary" id="send-json-btn">Send JSON Fetch</button>
          </div>
        </form>
        <div id="json-status" style="margin-top:0.75rem; font-size:0.88rem; color:var(--text-muted);"></div>
      </section>
    </div>

    <div class="grid-2">
      <section class="card">
        <h3>Incoming HTTP Headers</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Header</th><th>Value</th></tr></thead>
            <tbody>
              <?php foreach ($headers as $name => $val): ?>
                <tr>
                  <td><code><?= e((string)$name) ?></code></td>
                  <td><code><?= e((string)$val) ?></code></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

      <section class="card">
        <h3>Parsed Payloads &amp; Cookies</h3>
        <div class="terminal-wrap">
          <div class="terminal-header"><span>$_GET / $_POST / $_COOKIE / Body</span></div>
          <pre class="console-box">REQUEST_URI: <?= e($_SERVER['REQUEST_URI'] ?? '') ?>

$_GET:
<?= e(print_r($_GET, true)) ?>
$_POST:
<?= e(print_r($_POST, true)) ?>
$_COOKIE:
<?= e(print_r($_COOKIE, true)) ?>
RAW_BODY:
<?= e($rawBody ?: '(empty)') ?></pre>
        </div>
      </section>
    </div>
  </main>

  <script>
    document.getElementById('send-json-btn').addEventListener('click', async () => {
      const status = document.getElementById('json-status');
      status.textContent = 'Sending application/json POST request (watch Burp Proxy)...';
      const res = await fetch('burp_lab.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Custom-Lab': 'JSON-Test' },
        body: JSON.stringify({ action: 'telemetry_ping', tier: 'student', price: 100 })
      });
      status.textContent = 'JSON POST sent — HTTP ' + res.status + '. Inspect it in Burp Proxy -> HTTP history.';
    });
  </script>
</body>
</html>

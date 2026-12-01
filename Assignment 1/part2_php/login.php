<?php
session_start();
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/db_connect.php';
ensureDemoUsers($pdo);

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, username, email, password_hash, role FROM users WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    $ok = $user && password_verify($password, $user['password_hash']);

    $logStmt = $pdo->prepare(
        "INSERT INTO login_logs (username, success, ip_address, user_agent) VALUES (:u, :s, :ip, :ua)"
    );
    $logStmt->execute([
        ':u' => $username,
        ':s' => $ok ? 1 : 0,
        ':ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        ':ua' => substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 255),
    ]);

    if ($ok) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid username or password.';
}

renderPageStart(
    'Login (PHP + MySQL)',
    'login',
    'MySQL-Backed Authentication',
    'Sign in using PDO prepared statements, bcrypt password verification, and PHP sessions.',
    'Part 2 — Auth Flow'
);
?>
<div style="max-width: 480px; margin: 0 auto;">
  <section class="card">
    <h2>Sign In</h2>
    <div class="alert alert-info">
      <strong>Demo Credentials:</strong><br>
      <code>alice</code> / <code>Password123!</code> &nbsp;|&nbsp;
      <code>admin</code> / <code>AdminPass123!</code>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger"><strong><?= e($error) ?></strong></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autocomplete="username" placeholder="alice">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">
      </div>
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
        <button type="submit">Log In</button>
        <a href="register.php" style="font-size:0.9rem;">Need an account? Register &rarr;</a>
      </div>
    </form>
  </section>
</div>
<?php
renderPageEnd();

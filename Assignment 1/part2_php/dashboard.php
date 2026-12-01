<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/db_connect.php';

$users = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY id ASC")->fetchAll();
$logs = $pdo->query("SELECT username, success, ip_address, user_agent, attempted_at FROM login_logs ORDER BY id DESC LIMIT 10")->fetchAll();

renderPageStart(
    'Dashboard',
    'dashboard',
    'Welcome, ' . (string)$_SESSION['username'],
    'Authenticated session dashboard displaying MySQL user accounts and recent login telemetry.',
    'Role: ' . (string)$_SESSION['role']
);
?>
<section class="grid-4">
  <div class="stat-card">
    <div class="stat-label">User ID</div>
    <div class="stat-value">#<?= (int)$_SESSION['user_id'] ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Role</div>
    <div class="stat-value"><?= e((string)$_SESSION['role']) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Registered Users</div>
    <div class="stat-value"><?= count($users) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Session Actions</div>
    <div style="margin-top:0.5rem;">
      <a class="btn btn-secondary btn-sm" href="logout.php">Log Out</a>
    </div>
  </div>
</section>

<section class="card">
  <h3>Active Session Token</h3>
  <p style="margin:0;"><code>PHPSESSID = <?= e(session_id()) ?></code></p>
</section>

<section class="card">
  <h3>Registered Users (MySQL <code>users</code> Table)</h3>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th></tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= (int)$u['id'] ?></td>
            <td><strong><?= e((string)$u['username']) ?></strong></td>
            <td><?= e((string)$u['email']) ?></td>
            <td><span class="badge"><?= e((string)$u['role']) ?></span></td>
            <td><?= e((string)$u['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section class="card">
  <h3>Recent Login Attempts (MySQL <code>login_logs</code> Table)</h3>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Username</th><th>Status</th><th>IP Address</th><th>User-Agent</th><th>Time</th></tr>
      </thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td><?= e((string)$log['username']) ?></td>
            <td>
              <?php if ($log['success']): ?>
                <span class="badge badge-success">Success</span>
              <?php else: ?>
                <span class="badge badge-danger">Failed</span>
              <?php endif; ?>
            </td>
            <td><code><?= e((string)$log['ip_address']) ?></code></td>
            <td><small><?= e((string)$log['user_agent']) ?></small></td>
            <td><?= e((string)$log['attempted_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php
renderPageEnd();

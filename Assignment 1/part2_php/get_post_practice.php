<?php
require_once __DIR__ . '/_layout.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

renderPageStart(
    '$_GET and $_POST Practice',
    'getpost',
    '$_GET and $_POST Variable Handling',
    'Compare query string parameters vs HTTP body parameters captured by PHP.',
    'HTTP Method: ' . $method
);
?>
<div class="grid-2">
  <section class="card">
    <h2>Test GET Submission</h2>
    <form action="get_post_practice.php" method="GET">
      <div class="form-group">
        <label for="get-item">Search Term</label>
        <input type="text" id="get-item" name="search_term" placeholder="burp suite" required>
      </div>
      <div class="form-group">
        <label for="get-limit">Limit</label>
        <input type="number" id="get-limit" name="limit" value="10" min="1" max="100">
      </div>
      <button type="submit">Submit GET</button>
    </form>
  </section>

  <section class="card">
    <h2>Test POST Submission</h2>
    <form action="get_post_practice.php" method="POST">
      <div class="form-group">
        <label for="post-user">Username</label>
        <input type="text" id="post-user" name="username" placeholder="alice" required>
      </div>
      <div class="form-group">
        <label for="post-note">Note</label>
        <input type="text" id="post-note" name="note" placeholder="Intercept me in Burp Suite">
      </div>
      <button type="submit">Submit POST</button>
    </form>
  </section>
</div>

<div class="grid-2">
  <section class="card">
    <h3>$_GET Data (URL Query String)</h3>
    <?php if (!empty($_GET)): ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Key</th><th>Value</th></tr></thead>
          <tbody>
            <?php foreach ($_GET as $k => $v): ?>
              <tr>
                <td><code><?= e((string)$k) ?></code></td>
                <td><?= e(is_array($v) ? (string)json_encode($v) : (string)$v) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-info">No <code>$_GET</code> parameters received yet.</div>
    <?php endif; ?>
  </section>

  <section class="card">
    <h3>$_POST Data (HTTP Request Body)</h3>
    <?php if (!empty($_POST)): ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Key</th><th>Value</th></tr></thead>
          <tbody>
            <?php foreach ($_POST as $k => $v): ?>
              <tr>
                <td><code><?= e((string)$k) ?></code></td>
                <td><?= e(is_array($v) ? (string)json_encode($v) : (string)$v) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-info">No <code>$_POST</code> parameters received yet.</div>
    <?php endif; ?>
  </section>
</div>
<?php
renderPageEnd();

<?php
// Shared UI layout helpers for Part 2 PHP pages
declare(strict_types=1);

function e(string $val): string {
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}

function renderPageStart(
    string $title,
    string $activeNav = 'hub',
    ?string $heroTitle = null,
    ?string $heroSubtitle = null,
    ?string $badge = null
): void {
    $navItems = [
        'portal' => ['href' => '../index.html', 'label' => 'Portal'],
        'hub' => ['href' => 'index.php', 'label' => 'PHP Hub'],
        'getpost' => ['href' => 'get_post_practice.php', 'label' => '$_GET & $_POST'],
        'login' => ['href' => 'login.php', 'label' => 'Login'],
        'register' => ['href' => 'register.php', 'label' => 'Register'],
        'dashboard' => ['href' => 'dashboard.php', 'label' => 'Dashboard'],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>
  <link rel="stylesheet" href="../assets/theme.css">
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="../index.html">
        <span class="brand-icon">A1</span>
        <span>Part 2 — PHP &amp; MySQL</span>
      </a>
      <nav class="nav-links">
        <?php foreach ($navItems as $key => $item): ?>
          <a href="<?= e($item['href']) ?>" class="<?= $activeNav === $key ? 'active' : '' ?>">
            <?= e($item['label']) ?>
          </a>
        <?php endforeach; ?>
      </nav>
    </div>
  </header>
  <main class="container">
    <?php if ($heroTitle !== null): ?>
      <section class="hero">
        <?php if ($badge !== null): ?>
          <span class="badge"><?= e($badge) ?></span>
        <?php endif; ?>
        <h1><?= e($heroTitle) ?></h1>
        <?php if ($heroSubtitle !== null): ?>
          <p><?= e($heroSubtitle) ?></p>
        <?php endif; ?>
      </section>
    <?php endif;
}

function renderPageEnd(): void {
    ?>
  </main>
</body>
</html>
<?php
}

function renderScriptLab(string $scriptFile, string $title, string $topic, callable $runner, ?string $prev = null, ?string $next = null): void {
    ob_start();
    $runner();
    $output = (string)ob_get_clean();

    renderPageStart($title, 'hub', $title, $topic, "PHP Practice Script");
    ?>
    <section class="card">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem; margin-bottom:0.75rem;">
        <div>
          <h2 style="margin:0;">Execution Output</h2>
          <small style="color:var(--text-muted);">File: <code><?= e($scriptFile) ?></code></small>
        </div>
        <div style="display:flex; gap:0.5rem;">
          <?php if ($prev !== null): ?>
            <a class="btn btn-secondary btn-sm" href="<?= e($prev) ?>">&larr; Previous</a>
          <?php endif; ?>
          <a class="btn btn-secondary btn-sm" href="index.php">All Scripts</a>
          <?php if ($next !== null): ?>
            <a class="btn btn-sm" href="<?= e($next) ?>">Next &rarr;</a>
          <?php endif; ?>
        </div>
      </div>

      <div class="terminal-wrap">
        <div class="terminal-header">
          <span class="terminal-dots">
            <span class="terminal-dot" style="background:#ef4444"></span>
            <span class="terminal-dot" style="background:#f59e0b"></span>
            <span class="terminal-dot" style="background:#10b981"></span>
            <span style="margin-left:0.4rem;">PHP Output</span>
          </span>
          <span>PHP <?= e(PHP_VERSION) ?></span>
        </div>
        <pre class="console-box"><?= e($output) ?></pre>
      </div>
    </section>
    <?php
    renderPageEnd();
}

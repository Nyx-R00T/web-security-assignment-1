<?php
require_once __DIR__ . '/_layout.php';

$scripts = [
    ['file' => '01_variables_types.php', 'title' => '01. Variables & Data Types', 'desc' => 'Scalars, constants, arrays, and var_dump().'],
    ['file' => '02_operators_expressions.php', 'title' => '02. Operators & Expressions', 'desc' => 'Arithmetic, assignment, loose vs strict comparison.'],
    ['file' => '03_conditionals.php', 'title' => '03. Conditionals & Branching', 'desc' => 'if/elseif/else, switch, ternary, and null coalescing.'],
    ['file' => '04_for_while_loops.php', 'title' => '04. Loops (for / while / do-while)', 'desc' => 'Iteration patterns and break control flow.'],
    ['file' => '05_foreach_arrays.php', 'title' => '05. Arrays & foreach', 'desc' => 'Indexed, associative, and multidimensional arrays.'],
    ['file' => '06_functions_scope.php', 'title' => '06. Functions & Variable Scope', 'desc' => 'Typed args, defaults, global, and static variables.'],
    ['file' => '07_strings_math.php', 'title' => '07. String & Math Functions', 'desc' => 'Sanitization, string manipulation, and random_int().'],
    ['file' => '08_superglobals_server.php', 'title' => '08. Superglobals ($_SERVER & $_GET)', 'desc' => 'Inspect request headers, URI, and environment info.'],
    ['file' => '09_cookies_sessions.php', 'title' => '09. Cookies & Sessions', 'desc' => 'PHPSESSID and HttpOnly cookie persistence.'],
    ['file' => '10_file_form_helpers.php', 'title' => '10. Validation & Helpers', 'desc' => 'Email validation, username regex, and escaping.'],
];

renderPageStart(
    'Part 2: PHP & MySQL Practice Hub',
    'hub',
    'PHP Scripting & MySQL Practice Hub',
    '10 interactive PHP fundamentals scripts, $_GET/$_POST handling, and a MySQL-backed authentication workflow.',
    'Part 2 — XAMPP / LAMP'
);
?>
<section class="card">
  <h2>10 Basic PHP Scripts</h2>
  <div class="grid-2">
    <?php foreach ($scripts as $s): ?>
      <article class="card card-interactive" style="margin-bottom:0;">
        <h3 style="margin-bottom:0.3rem; font-size:1rem;">
          <a href="<?= e($s['file']) ?>"><?= e($s['title']) ?></a>
        </h3>
        <p style="margin:0; color:var(--text-muted); font-size:0.9rem;"><?= e($s['desc']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="grid-2">
  <article class="card card-interactive">
    <span class="badge">Request Handling</span>
    <h3>$_GET &amp; $_POST Lab</h3>
    <p>Submit GET and POST forms side-by-side and inspect sanitized server-side arrays.</p>
    <a class="btn" href="get_post_practice.php">Open $_GET / $_POST Lab</a>
  </article>

  <article class="card card-interactive">
    <span class="badge badge-success">MySQL + PDO</span>
    <h3>Login &amp; Session Auth</h3>
    <p>Test registration, bcrypt verification, PDO prepared statements, and login audit logs.</p>
    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
      <a class="btn" href="login.php">Login Form</a>
      <a class="btn btn-secondary" href="register.php">Register</a>
    </div>
  </article>
</section>
<?php
renderPageEnd();

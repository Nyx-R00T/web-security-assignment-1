<?php
session_start();
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/db_connect.php';
ensureDemoUsers($pdo);

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
        $errors[] = 'Username must be 3-30 characters (letters, numbers, underscore).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, 'student')"
            );
            $stmt->execute([
                ':u' => $username,
                ':e' => $email,
                ':p' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            $success = 'Account created successfully! You can now log in.';
        } catch (PDOException $e) {
            if ((int)$e->errorInfo[1] === 1062) {
                $errors[] = 'Username or email is already registered.';
            } else {
                $errors[] = 'Registration failed: ' . $e->getMessage();
            }
        }
    }
}

renderPageStart(
    'Register Account',
    'register',
    'Create Student Account',
    'Registers a new user into MySQL using password_hash() and PDO prepared statements.',
    'Part 2 — Registration'
);
?>
<div style="max-width: 480px; margin: 0 auto;">
  <section class="card">
    <h2>Register</h2>
    <?php if ($success): ?>
      <div class="alert alert-success">
        <strong><?= e($success) ?></strong> <a href="login.php">Go to Login &rarr;</a>
      </div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="clean-list" style="margin:0;">
          <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="register.php" method="POST">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" minlength="3" maxlength="30" required placeholder="new_student">
      </div>
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required placeholder="student@example.com">
      </div>
      <div class="form-group">
        <label for="password">Password (min 8 chars)</label>
        <input type="password" id="password" name="password" minlength="8" required>
      </div>
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
        <button type="submit">Create Account</button>
        <a href="login.php" style="font-size:0.9rem;">Already registered? Sign In &rarr;</a>
      </div>
    </form>
  </section>
</div>
<?php
renderPageEnd();

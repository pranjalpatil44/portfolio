<?php
session_start();
if (!empty($_SESSION['admin'])) { header('Location: dashboard.php'); exit; }

// Change this password hash: run php -r "echo password_hash('yourpassword', PASSWORD_DEFAULT);"
define('ADMIN_PASS_HASH', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); // password: password

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (password_verify($_POST['password'] ?? '', ADMIN_PASS_HASH)) {
    $_SESSION['admin'] = true;
    header('Location: dashboard.php');
    exit;
  }
  $error = 'AuthError: Invalid password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login | Pranjal</title>
  <link rel="stylesheet" href="../assets/css/style.css" />
  <link rel="stylesheet" href="assets/css/admin.css" />
</head>
<body>
<canvas id="particles"></canvas>

<div class="login-wrap">
  <div class="terminal" style="width:100%;max-width:420px">
    <div class="terminal-bar">
      <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
      <span class="terminal-title">admin.login() — secure</span>
    </div>
    <div class="terminal-body">
      <div class="line" style="margin-bottom:1.5rem">
        <span class="ln">1</span>
        <span><span class="fn">authenticate</span><span class="punc">(</span><span class="param">user</span><span class="punc">=</span><span class="str">"pranjal"</span><span class="punc">)</span></span>
      </div>

      <?php if ($error): ?>
      <div class="admin-alert admin-alert-error"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="field">
          <label class="field-label">password <span class="req">*</span></label>
          <input type="password" name="password" class="field-input" placeholder="enter_password" autofocus required />
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:1rem">
          ▶ login()
        </button>
      </form>

      <div style="margin-top:1rem;font-size:0.68rem;color:var(--muted)">
        <a href="../index.php" style="color:var(--muted2);text-decoration:none">← back to portfolio</a>
      </div>
    </div>
  </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>

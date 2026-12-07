<?php
// Admin login (demo username/password are in includes/db.php)
// The same file also does ADMIN LOGOUT when the link is login.php?logout=1
require '../includes/db.php';

if (isset($_GET['logout'])) {
    session_destroy();
    go('login.php');
}
if (isset($_SESSION['admin'])) go('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['username'] ?? '') === ADMIN_USER && ($_POST['password'] ?? '') === ADMIN_PASS) {
        $_SESSION['admin'] = true;
        go('dashboard.php');
    }
    $error = "Wrong username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login | VRMS</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="container">
  <div class="box form-box" style="margin-top:60px">
    <h1>🛠 Admin Login</h1>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <label>Username</label><input type="text" name="username" required>
      <label>Password</label><input type="password" name="password" required>
      <button class="btn" type="submit">Login</button>
      <a class="btn gray" href="../index.php">Back to site</a>
    </form>
    <p class="muted" style="margin-top:12px">Demo login: admin / admin123</p>
  </div>
</main>
</body>
</html>

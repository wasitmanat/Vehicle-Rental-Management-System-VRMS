<?php
// Customer login: find by email -> verify password -> start session
// The same file also does LOGOUT when the link is login.php?logout=1
require 'includes/db.php';
require 'includes/layout.php';

if (isset($_GET['logout'])) {
    session_destroy();
    go('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT customer_id, name, password FROM customers WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['customer_id']   = $user['customer_id'];
        $_SESSION['customer_name'] = $user['name'];
        go('vehicles.php');
    }
    $error = "Wrong email or password.";
}
page_header('Login');
?>
<div class="box form-box">
  <h1>Customer Login</h1>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <label>Email</label><input type="email" name="email" required>
    <label>Password</label><input type="password" name="password" required>
    <button class="btn" type="submit">Login</button>
  </form>
  <p class="muted" style="margin-top:12px"><a href="forgot-password.php">Forgot your password?</a></p>
  <p class="muted" style="margin-top:6px">New here? <a href="register.php">Create an account</a></p>
</div>
<?php page_footer(); ?>

<?php
// Customer registration: validate -> hash password -> INSERT into customers
require 'includes/db.php';
require 'includes/layout.php';
$errors = [];
$name = $phone = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $phone === '' || $email === '' || $password === '') $errors[] = "All fields are required.";
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if ($password !== '' && strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

    if (!$errors) {
        $check = $conn->prepare("SELECT customer_id FROM customers WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) $errors[] = "This email is already registered.";
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);   // never store plain passwords
        $stmt = $conn->prepare("INSERT INTO customers (name, phone, email, password) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $phone, $email, $hash);
        if ($stmt->execute()) {
            flash('success', 'Registration successful! Please login.');
            go('login.php');
        }
        $errors[] = "Could not register. Please try again.";
    }
}
page_header('Register');
?>
<div class="box form-box">
  <h1>Create Account</h1>
  <?php foreach ($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post">
    <label>Full Name</label><input type="text" name="name" value="<?= e($name) ?>" required>
    <label>Phone</label><input type="text" name="phone" value="<?= e($phone) ?>" required>
    <label>Email</label><input type="email" name="email" value="<?= e($email) ?>" required>
    <label>Password (min 6 chars)</label><input type="password" name="password" required>
    <button class="btn" type="submit">Register</button>
  </form>
  <p class="muted" style="margin-top:12px">Already have an account? <a href="login.php">Login</a></p>
</div>
<?php page_footer(); ?>

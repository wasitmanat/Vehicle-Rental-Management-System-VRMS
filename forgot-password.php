<?php
// Forgot password: verify identity with email + phone number, then set a new password
require 'includes/db.php';
require 'includes/layout.php';
$error = '';

// keep digits only, so "0171-100 0000" equals "01711000000"
function only_digits($text) { return preg_replace('/\D/', '', $text); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($email === '' || $phone === '' || $new === '' || $confirm === '') {
        $error = "All fields are required.";
    } elseif (strlen($new) < 6) {
        $error = "New password must be at least 6 characters.";
    } elseif ($new !== $confirm) {
        $error = "The two passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT customer_id, phone FROM customers WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        // same message for "no such email" and "wrong phone" so nothing is revealed
        if (!$user || only_digits($user['phone']) !== only_digits($phone)) {
            $error = "Email and phone number do not match our records.";
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $upd = $conn->prepare("UPDATE customers SET password=? WHERE customer_id=?");
            $upd->bind_param("si", $hash, $user['customer_id']);
            if ($upd->execute()) {
                flash('success', 'Password changed successfully. Please login with your new password.');
                go('login.php');
            }
            $error = "Could not change the password. Please try again.";
        }
    }
}
page_header('Forgot Password');
?>
<div class="box form-box">
  <h1>Forgot Password</h1>
  <p class="muted">Enter the email and phone number you registered with, then choose a new password.</p>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <label>Email</label><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
    <label>Registered Phone Number</label><input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" required>
    <label>New Password (min 6 chars)</label><input type="password" name="new_password" required>
    <label>Confirm New Password</label><input type="password" name="confirm_password" required>
    <button class="btn" type="submit">Change Password</button>
    <a class="btn gray" href="login.php">Back to Login</a>
  </form>
</div>
<?php page_footer(); ?>

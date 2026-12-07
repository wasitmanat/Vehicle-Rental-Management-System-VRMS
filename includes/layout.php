<?php
// ===== layout.php : top and bottom of every PUBLIC page =====
// page_header('Title') prints the menu, page_footer() closes the page.
function page_header($title) {
    $logged_in = isset($_SESSION['customer_id']);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Vehicle Rental</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a class="brand" href="index.php">🚗 VRMS</a>
    <nav>
      <a href="index.php">Home</a>
      <a href="vehicles.php">Vehicles</a>
      <?php if ($logged_in): ?>
        <a href="my-bookings.php">My Bookings</a>
        <a href="login.php?logout=1">Logout (<?= e($_SESSION['customer_name']) ?>)</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
      <a href="admin/login.php" class="admin-link">Admin</a>
    </nav>
  </div>
</header>
<main class="container">
<?php
    show_flash();
}

function page_footer() {
    ?>
</main>
<footer class="site-footer">
  <div class="container">Vehicle Rental Management System &middot; Web Database Lab Final Project &middot; Demo payments only</div>
</footer>
</body>
</html>
<?php
}

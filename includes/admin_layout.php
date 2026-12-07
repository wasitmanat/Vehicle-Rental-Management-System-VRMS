<?php
// ===== admin_layout.php : top and bottom of every ADMIN page =====
function admin_header($title) {
    $current = basename($_SERVER['PHP_SELF']);
    if ($current === 'vehicle-form.php') $current = 'manage-vehicles.php';   // keep "Vehicles" highlighted
    $links = [
        'dashboard.php'        => 'Dashboard',
        'manage-vehicles.php'  => 'Vehicles',
        'manage-customers.php' => 'Customers',
        'manage-bookings.php'  => 'Bookings',
        'manage-payments.php'  => 'Payments',
        'manage-returns.php'   => 'Returns',
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | VRMS Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="site-header admin">
  <div class="container nav">
    <a class="brand" href="dashboard.php">🛠 VRMS Admin</a>
    <nav>
      <?php foreach ($links as $file => $label): ?>
        <a class="<?= $file === $current ? 'active' : '' ?>" href="<?= $file ?>"><?= $label ?></a>
      <?php endforeach; ?>
      <a href="../index.php">View Site</a>
      <a href="login.php?logout=1">Logout</a>
    </nav>
  </div>
</header>
<main class="container">
<?php
    show_flash();
}

function admin_footer() {
    ?>
</main>
<footer class="site-footer"><div class="container">VRMS Admin Panel &middot; Demo payments only</div></footer>
</body>
</html>
<?php
}

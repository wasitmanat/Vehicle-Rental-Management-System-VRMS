<?php
// Homepage: hero banner, vehicle counts, 3 featured vehicles and "how it works"
require 'includes/db.php';
require 'includes/layout.php';

$featured    = $conn->query("SELECT * FROM vehicles WHERE status='available' ORDER BY vehicle_id LIMIT 3");
$total_cars  = one_value($conn, "SELECT COUNT(*) FROM vehicles WHERE category='car'");
$total_bikes = one_value($conn, "SELECT COUNT(*) FROM vehicles WHERE category='motorcycle'");

page_header('Home');
?>
<section class="hero">
  <h1>Rent a Car or Motorcycle Easily</h1>
  <p>Browse vehicles, pick your dates and book online in a few clicks.</p>
  <a class="btn yellow" href="vehicles.php">Browse Vehicles</a>
</section>

<div class="stats">
  <div class="stat"><div class="num"><?= $total_cars ?></div><div class="lbl">Cars</div></div>
  <div class="stat"><div class="num"><?= $total_bikes ?></div><div class="lbl">Motorcycles</div></div>
</div>

<h2>Featured Vehicles</h2>
<div class="grid">
<?php while ($v = $featured->fetch_assoc()): ?>
  <div class="card">
    <div class="pic"><?= vehicle_pic($v) ?></div>
    <div class="body">
      <h3><?= e($v['name']) ?></h3>
      <div class="muted"><?= e($v['brand']) ?> &middot; <?= e($v['model']) ?></div>
      <div class="price"><?= money($v['rent_per_day']) ?> / day</div>
      <a class="btn small" href="booking.php?id=<?= $v['vehicle_id'] ?>">Book Now</a>
    </div>
  </div>
<?php endwhile; ?>
</div>

<h2>How It Works</h2>
<div class="grid">
  <div class="card"><div class="body"><h3>1. Register</h3><p class="muted">Create a free customer account and login.</p></div></div>
  <div class="card"><div class="body"><h3>2. Book</h3><p class="muted">Choose a vehicle and your pickup and return dates.</p></div></div>
  <div class="card"><div class="body"><h3>3. Ride</h3><p class="muted">The admin confirms, records your payment and your return.</p></div></div>
</div>
<?php page_footer(); ?>

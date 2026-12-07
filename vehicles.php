<?php
// Vehicle listing with an optional category filter (?category=car or motorcycle)
require 'includes/db.php';
require 'includes/layout.php';

$cat = $_GET['category'] ?? 'all';
if ($cat === 'car' || $cat === 'motorcycle') {
    $stmt = $conn->prepare("SELECT * FROM vehicles WHERE category=? ORDER BY status, vehicle_id");
    $stmt->bind_param("s", $cat);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM vehicles ORDER BY status, vehicle_id");
}
page_header('Vehicles');
?>
<h1>Our Vehicles</h1>
<p class="sub">Choose a vehicle and book it for your dates.</p>

<div class="filters">
  <a class="btn small" href="vehicles.php">All</a>
  <a class="btn small gray" href="vehicles.php?category=car">Cars</a>
  <a class="btn small gray" href="vehicles.php?category=motorcycle">Motorcycles</a>
</div>

<div class="grid">
<?php while ($v = $result->fetch_assoc()): ?>
  <div class="card">
    <div class="pic"><?= vehicle_pic($v) ?></div>
    <div class="body">
      <h3><?= e($v['name']) ?></h3>
      <div class="muted"><?= e(ucfirst($v['category'])) ?> &middot; <?= e($v['brand']) ?> <?= e($v['model']) ?></div>
      <p class="muted"><?= e($v['description']) ?></p>
      <div class="price"><?= money($v['rent_per_day']) ?> / day</div>
      <?= badge($v['status']) ?>
      <?php if ($v['status'] === 'available'): ?>
        <a class="btn small" href="booking.php?id=<?= $v['vehicle_id'] ?>">Book Now</a>
      <?php endif; ?>
    </div>
  </div>
<?php endwhile; ?>
</div>
<?php page_footer(); ?>

<?php
// Customer booking history (JOIN bookings + vehicles, plus how much was paid)
require 'includes/db.php';
require 'includes/layout.php';
require_customer();

$stmt = $conn->prepare("
  SELECT b.*, v.name AS vehicle_name,
         (SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.booking_id=b.booking_id AND p.payment_status='paid') AS paid_amount
  FROM bookings b
  JOIN vehicles v ON v.vehicle_id = b.vehicle_id
  WHERE b.customer_id = ?
  ORDER BY b.booking_id DESC");
$stmt->bind_param("i", $_SESSION['customer_id']);
$stmt->execute();
$result = $stmt->get_result();

page_header('My Bookings');
?>
<h1>My Bookings</h1>
<p class="sub">Your rental history and booking status.</p>
<div class="table-wrap">
<table>
  <tr><th>#</th><th>Vehicle</th><th>Pickup</th><th>Return</th><th>Days</th><th>Total</th><th>Paid</th><th>Status</th></tr>
  <?php if ($result->num_rows === 0): ?>
    <tr><td colspan="8">No bookings yet. <a href="vehicles.php">Browse vehicles</a></td></tr>
  <?php endif; ?>
  <?php while ($b = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $b['booking_id'] ?></td>
      <td><?= e($b['vehicle_name']) ?></td>
      <td><?= e($b['pickup_date']) ?></td>
      <td><?= e($b['return_date']) ?></td>
      <td><?= $b['total_days'] ?></td>
      <td><?= money($b['total_amount']) ?></td>
      <td><?= money($b['paid_amount']) ?></td>
      <td><?= badge($b['status']) ?></td>
    </tr>
  <?php endwhile; ?>
</table>
</div>
<?php page_footer(); ?>

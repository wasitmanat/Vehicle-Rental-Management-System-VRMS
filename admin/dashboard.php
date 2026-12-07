<?php
// Admin dashboard: summary numbers + latest bookings and payments
require '../includes/db.php';
require '../includes/admin_layout.php';
require_admin();

$n_vehicles  = one_value($conn, "SELECT COUNT(*) FROM vehicles");
$n_available = one_value($conn, "SELECT COUNT(*) FROM vehicles WHERE status='available'");
$n_customers = one_value($conn, "SELECT COUNT(*) FROM customers");
$n_bookings  = one_value($conn, "SELECT COUNT(*) FROM bookings");
$n_pending   = one_value($conn, "SELECT COUNT(*) FROM bookings WHERE status='pending'");
$n_completed = one_value($conn, "SELECT COUNT(*) FROM bookings WHERE status='completed'");
$revenue     = one_value($conn, "SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status='paid'");

$recent_bookings = $conn->query("SELECT b.booking_id, c.name AS cname, v.name AS vname, b.total_amount, b.status
  FROM bookings b JOIN customers c ON c.customer_id=b.customer_id JOIN vehicles v ON v.vehicle_id=b.vehicle_id
  ORDER BY b.booking_id DESC LIMIT 5");
$recent_payments = $conn->query("SELECT transaction_id, booking_id, amount, payment_method, payment_status
  FROM payments ORDER BY payment_id DESC LIMIT 5");

admin_header('Dashboard');
?>
<h1>Dashboard</h1>
<p class="sub">Overview of the rental system.</p>
<div class="stats">
  <div class="stat"><div class="num"><?= $n_vehicles ?></div><div class="lbl">Vehicles (<?= $n_available ?> available)</div></div>
  <div class="stat"><div class="num"><?= $n_customers ?></div><div class="lbl">Customers</div></div>
  <div class="stat"><div class="num"><?= $n_bookings ?></div><div class="lbl">Bookings (<?= $n_pending ?> pending)</div></div>
  <div class="stat"><div class="num"><?= $n_completed ?></div><div class="lbl">Completed Rentals</div></div>
  <div class="stat"><div class="num"><?= money($revenue) ?></div><div class="lbl">Paid (demo) Revenue</div></div>
</div>

<h2>Latest Bookings</h2>
<div class="table-wrap"><table>
  <tr><th>#</th><th>Customer</th><th>Vehicle</th><th>Total</th><th>Status</th></tr>
  <?php while ($b = $recent_bookings->fetch_assoc()): ?>
  <tr><td><?= $b['booking_id'] ?></td><td><?= e($b['cname']) ?></td><td><?= e($b['vname']) ?></td>
      <td><?= money($b['total_amount']) ?></td><td><?= badge($b['status']) ?></td></tr>
  <?php endwhile; ?>
</table></div>

<h2>Latest Payments</h2>
<div class="table-wrap"><table>
  <tr><th>Transaction ID</th><th>Booking</th><th>Amount</th><th>Method</th><th>Status</th></tr>
  <?php while ($p = $recent_payments->fetch_assoc()): ?>
  <tr><td><?= e($p['transaction_id']) ?></td><td>#<?= $p['booking_id'] ?></td>
      <td><?= money($p['amount']) ?></td><td><?= e($p['payment_method']) ?></td><td><?= badge($p['payment_status']) ?></td></tr>
  <?php endwhile; ?>
</table></div>
<?php admin_footer(); ?>

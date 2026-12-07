<?php
// Booking list for the admin. The Confirm / Cancel buttons send the form to booking-actions.php
require '../includes/db.php';
require '../includes/admin_layout.php';
require_admin();

$bookings = $conn->query("SELECT b.*, c.name AS cname, c.phone, v.name AS vname,
    (SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.booking_id=b.booking_id AND p.payment_status='paid') AS paid_amount
  FROM bookings b
  JOIN customers c ON c.customer_id=b.customer_id
  JOIN vehicles v ON v.vehicle_id=b.vehicle_id
  ORDER BY b.booking_id DESC");
admin_header('Manage Bookings');
?>
<h1>Manage Bookings</h1>
<p class="sub">Confirm or cancel customer bookings. Confirming a booking marks the vehicle unavailable.</p>
<div class="table-wrap"><table>
  <tr><th>#</th><th>Customer</th><th>Vehicle</th><th>Pickup</th><th>Return</th><th>Days</th><th>Total</th><th>Paid</th><th>Status</th><th>Actions</th></tr>
  <?php if ($bookings->num_rows === 0): ?><tr><td colspan="10">No bookings yet.</td></tr><?php endif; ?>
  <?php while ($b = $bookings->fetch_assoc()): ?>
  <tr>
    <td><?= $b['booking_id'] ?></td>
    <td><?= e($b['cname']) ?><br><span class="muted"><?= e($b['phone']) ?></span></td>
    <td><?= e($b['vname']) ?></td><td><?= e($b['pickup_date']) ?></td><td><?= e($b['return_date']) ?></td>
    <td><?= $b['total_days'] ?></td><td><?= money($b['total_amount']) ?></td>
    <td><?= money($b['paid_amount']) ?></td><td><?= badge($b['status']) ?></td>
    <td>
      <?php if ($b['status'] === 'pending'): ?>
        <form method="post" action="booking-actions.php"><input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>"><input type="hidden" name="action" value="confirm">
          <button class="btn small green" type="submit" style="margin-top:0">Confirm</button></form>
      <?php endif; ?>
      <?php if (in_array($b['status'], ['pending', 'confirmed'])): ?>
        <form method="post" action="booking-actions.php" onsubmit="return confirm('Cancel this booking?');"><input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>"><input type="hidden" name="action" value="cancel">
          <button class="btn small red" type="submit" style="margin-top:0">Cancel</button></form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endwhile; ?>
</table></div>
<?php admin_footer(); ?>

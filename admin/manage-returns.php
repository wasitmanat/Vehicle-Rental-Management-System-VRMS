<?php
// Returns page: the return form and the list of completed rentals. Saved by transaction-actions.php
require '../includes/db.php';
require '../includes/admin_layout.php';
require_admin();

$open = $conn->query("SELECT b.booking_id, b.return_date, c.name AS cname, v.name AS vname
  FROM bookings b JOIN customers c ON c.customer_id=b.customer_id JOIN vehicles v ON v.vehicle_id=b.vehicle_id
  WHERE b.status='confirmed' ORDER BY b.booking_id DESC");
$done = $conn->query("SELECT r.*, b.pickup_date, b.return_date, c.name AS cname, v.name AS vname
  FROM returns r JOIN bookings b ON b.booking_id=r.booking_id
  JOIN customers c ON c.customer_id=b.customer_id JOIN vehicles v ON v.vehicle_id=b.vehicle_id
  ORDER BY r.return_id DESC");
admin_header('Manage Returns');
?>
<h1>Manage Returns</h1>
<p class="sub">Record a returned vehicle. The booking becomes <b>completed</b> and the vehicle becomes <b>available</b> again.</p>

<div class="box">
  <h2 style="margin-top:0">Record a Return</h2>
  <form method="post" action="transaction-actions.php">
    <input type="hidden" name="action" value="add_return">
    <label>Confirmed Booking *</label>
    <select name="booking_id" required>
      <option value="">-- select booking --</option>
      <?php while ($o = $open->fetch_assoc()): ?>
        <option value="<?= $o['booking_id'] ?>">#<?= $o['booking_id'] ?> &mdash; <?= e($o['cname']) ?> / <?= e($o['vname']) ?> (due <?= e($o['return_date']) ?>)</option>
      <?php endwhile; ?>
    </select>
    <div class="row">
      <div><label>Actual Return Date *</label><input type="date" name="actual_return_date" value="<?= date('Y-m-d') ?>" required></div>
      <div><label>Vehicle Condition</label><select name="vehicle_condition"><option value="good">Good</option><option value="minor damage">Minor damage</option><option value="major damage">Major damage</option></select></div>
    </div>
    <label>Remarks</label><input type="text" name="remarks" maxlength="255">
    <button class="btn" type="submit">Save Return</button>
  </form>
</div>

<h2>Completed Rentals</h2>
<div class="table-wrap"><table>
  <tr><th>Return ID</th><th>Booking</th><th>Customer</th><th>Vehicle</th><th>Pickup</th><th>Due</th><th>Returned</th><th>Condition</th><th>Remarks</th></tr>
  <?php if ($done->num_rows === 0): ?><tr><td colspan="9">No returns recorded yet.</td></tr><?php endif; ?>
  <?php while ($r = $done->fetch_assoc()): ?>
  <tr><td><?= $r['return_id'] ?></td><td>#<?= $r['booking_id'] ?></td><td><?= e($r['cname']) ?></td><td><?= e($r['vname']) ?></td>
      <td><?= e($r['pickup_date']) ?></td><td><?= e($r['return_date']) ?></td><td><?= e($r['actual_return_date']) ?></td>
      <td><?= e($r['vehicle_condition']) ?></td><td><?= e($r['remarks']) ?></td></tr>
  <?php endwhile; ?>
</table></div>
<?php admin_footer(); ?>

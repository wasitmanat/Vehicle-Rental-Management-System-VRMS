<?php
// Payments page: the form and the transaction history. The forms are saved by transaction-actions.php
require '../includes/db.php';
require '../includes/admin_layout.php';
require_admin();

$open = $conn->query("SELECT b.booking_id, b.total_amount, c.name AS cname, v.name AS vname
  FROM bookings b JOIN customers c ON c.customer_id=b.customer_id JOIN vehicles v ON v.vehicle_id=b.vehicle_id
  WHERE b.status IN ('pending','confirmed') ORDER BY b.booking_id DESC");
$payments = $conn->query("SELECT p.*, c.name AS cname, v.name AS vname
  FROM payments p JOIN bookings b ON b.booking_id=p.booking_id
  JOIN customers c ON c.customer_id=b.customer_id JOIN vehicles v ON v.vehicle_id=b.vehicle_id
  ORDER BY p.payment_id DESC");
admin_header('Manage Payments');
?>
<h1>Manage Payments</h1>
<p class="sub">Demo payments only &mdash; no real money is transferred.</p>

<div class="box">
  <h2 style="margin-top:0">Record a Payment</h2>
  <form method="post" action="transaction-actions.php">
    <input type="hidden" name="action" value="add_payment">
    <label>Booking *</label>
    <select name="booking_id" required>
      <option value="">-- select booking --</option>
      <?php while ($o = $open->fetch_assoc()): ?>
        <option value="<?= $o['booking_id'] ?>">#<?= $o['booking_id'] ?> &mdash; <?= e($o['cname']) ?> / <?= e($o['vname']) ?> (<?= money($o['total_amount']) ?>)</option>
      <?php endwhile; ?>
    </select>
    <div class="row">
      <div><label>Transaction ID *</label><input type="text" name="transaction_id" placeholder="e.g. TXN1001" required></div>
      <div><label>Amount (৳) *</label><input type="number" step="0.01" min="1" name="amount" required></div>
    </div>
    <div class="row">
      <div><label>Payment Method</label><select name="payment_method"><option>bKash</option><option>Nagad</option><option>Card</option></select></div>
      <div><label>Payment Status</label><select name="payment_status"><option value="paid">Paid</option><option value="pending">Pending</option><option value="failed">Failed</option></select></div>
    </div>
    <button class="btn" type="submit">Save Payment</button>
  </form>
</div>

<h2>Transaction History</h2>
<div class="table-wrap"><table>
  <tr><th>ID</th><th>Transaction ID</th><th>Booking</th><th>Customer</th><th>Vehicle</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th><th></th></tr>
  <?php if ($payments->num_rows === 0): ?><tr><td colspan="10">No payments recorded yet.</td></tr><?php endif; ?>
  <?php while ($p = $payments->fetch_assoc()): ?>
  <tr>
    <td><?= $p['payment_id'] ?></td><td><?= e($p['transaction_id']) ?></td><td>#<?= $p['booking_id'] ?></td>
    <td><?= e($p['cname']) ?></td><td><?= e($p['vname']) ?></td><td><?= money($p['amount']) ?></td>
    <td><?= e($p['payment_method']) ?></td><td><?= badge($p['payment_status']) ?></td><td><?= e($p['payment_date']) ?></td>
    <td><?php if ($p['payment_status'] === 'pending'): ?>
      <form method="post" action="transaction-actions.php"><input type="hidden" name="action" value="mark_paid"><input type="hidden" name="payment_id" value="<?= $p['payment_id'] ?>">
      <button class="btn small green" type="submit" style="margin-top:0">Mark Paid</button></form>
    <?php endif; ?></td>
  </tr>
  <?php endwhile; ?>
</table></div>
<?php admin_footer(); ?>

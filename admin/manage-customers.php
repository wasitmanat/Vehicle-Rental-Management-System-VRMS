<?php
// Customer records: view all customers and DELETE (blocked by the foreign key if they have bookings)
require '../includes/db.php';
require '../includes/admin_layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['customer_id'];
    $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) flash('success', 'Customer deleted.');
    else flash('error', 'Cannot delete: this customer has bookings (foreign key protection).');
    go('manage-customers.php');
}

$customers = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM bookings b WHERE b.customer_id=c.customer_id) AS n_bookings
  FROM customers c ORDER BY c.customer_id DESC");
admin_header('Manage Customers');
?>
<h1>Manage Customers</h1>
<p class="sub">Registered customers and how many bookings they made.</p>
<div class="table-wrap"><table>
  <tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Registered</th><th>Bookings</th><th>Action</th></tr>
  <?php if ($customers->num_rows === 0): ?><tr><td colspan="7">No customers yet.</td></tr><?php endif; ?>
  <?php while ($c = $customers->fetch_assoc()): ?>
  <tr>
    <td><?= $c['customer_id'] ?></td><td><?= e($c['name']) ?></td><td><?= e($c['phone']) ?></td>
    <td><?= e($c['email']) ?></td><td><?= e($c['created_at']) ?></td><td><?= $c['n_bookings'] ?></td>
    <td><form method="post" onsubmit="return confirm('Delete this customer?');">
      <input type="hidden" name="customer_id" value="<?= $c['customer_id'] ?>">
      <button class="btn small red" type="submit" style="margin-top:0">Delete</button></form></td>
  </tr>
  <?php endwhile; ?>
</table></div>
<?php admin_footer(); ?>

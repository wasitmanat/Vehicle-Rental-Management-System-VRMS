<?php
// List of all vehicles + DELETE. Adding and editing happens in vehicle-form.php
require '../includes/db.php';
require '../includes/admin_layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // the Delete button was pressed
    $id = (int)$_POST['vehicle_id'];
    $stmt = $conn->prepare("DELETE FROM vehicles WHERE vehicle_id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) flash('success', 'Vehicle deleted.');
    else flash('error', 'Cannot delete: this vehicle has bookings. Set it to unavailable instead.');
    go('manage-vehicles.php');
}

$vehicles = $conn->query("SELECT * FROM vehicles ORDER BY vehicle_id DESC");
admin_header('Manage Vehicles');
?>
<h1>Manage Vehicles</h1>
<p class="sub">Add, edit and delete vehicles. Change the status to control availability.</p>
<p style="margin-bottom:16px"><a class="btn" href="vehicle-form.php">+ Add New Vehicle</a></p>

<div class="table-wrap"><table>
  <tr><th>ID</th><th>Name</th><th>Category</th><th>Brand / Model</th><th>Reg. No</th><th>Rent/Day</th><th>Status</th><th>Actions</th></tr>
  <?php while ($v = $vehicles->fetch_assoc()): ?>
  <tr>
    <td><?= $v['vehicle_id'] ?></td><td><?= e($v['name']) ?></td><td><?= e($v['category']) ?></td>
    <td><?= e($v['brand']) ?> <?= e($v['model']) ?></td><td><?= e($v['registration_no']) ?></td>
    <td><?= money($v['rent_per_day']) ?></td><td><?= badge($v['status']) ?></td>
    <td>
      <a class="btn small" href="vehicle-form.php?id=<?= $v['vehicle_id'] ?>">Edit</a>
      <form method="post" onsubmit="return confirm('Delete this vehicle?');">
        <input type="hidden" name="vehicle_id" value="<?= $v['vehicle_id'] ?>">
        <button class="btn small red" type="submit" style="margin-top:0">Delete</button>
      </form>
    </td>
  </tr>
  <?php endwhile; ?>
</table></div>
<?php admin_footer(); ?>

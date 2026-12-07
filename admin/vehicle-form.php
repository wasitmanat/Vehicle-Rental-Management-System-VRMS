<?php
// Add a new vehicle OR edit one (vehicle-form.php?id=3): same form, INSERT or UPDATE
require '../includes/db.php';
require '../includes/admin_layout.php';
require_admin();

$id = (int)($_GET['id'] ?? $_POST['vehicle_id'] ?? 0);          // 0 means "add new"
$v = ['name'=>'', 'category'=>'car', 'brand'=>'', 'model'=>'', 'registration_no'=>'',
      'rent_per_day'=>'', 'status'=>'available', 'image'=>'', 'description'=>''];

if ($id > 0) {                                                  // edit mode: load the vehicle
    $stmt = $conn->prepare("SELECT * FROM vehicles WHERE vehicle_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $v = $stmt->get_result()->fetch_assoc();
    if (!$v) go('manage-vehicles.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $key => $old) { if (isset($_POST[$key])) $v[$key] = trim($_POST[$key]); }
    $rent = (float)$v['rent_per_day'];

    if ($v['name'] === '' || $v['brand'] === '' || $v['model'] === '' || $v['registration_no'] === '' || $rent <= 0) {
        flash('error', 'Please fill all required fields (rent must be above 0).');
    } else {
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE vehicles SET name=?,category=?,brand=?,model=?,registration_no=?,rent_per_day=?,status=?,image=?,description=? WHERE vehicle_id=?");
            $stmt->bind_param("sssssdsssi", $v['name'], $v['category'], $v['brand'], $v['model'], $v['registration_no'], $rent, $v['status'], $v['image'], $v['description'], $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO vehicles (name,category,brand,model,registration_no,rent_per_day,status,image,description) VALUES (?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssdsss", $v['name'], $v['category'], $v['brand'], $v['model'], $v['registration_no'], $rent, $v['status'], $v['image'], $v['description']);
        }
        if ($stmt->execute()) {
            flash('success', $id > 0 ? 'Vehicle updated.' : 'Vehicle added.');
            go('manage-vehicles.php');
        }
        flash('error', 'Could not save the vehicle (registration number may already exist).');
    }
}
admin_header($id > 0 ? 'Edit Vehicle' : 'Add Vehicle');
?>
<h1><?= $id > 0 ? 'Edit Vehicle #' . $id : 'Add New Vehicle' ?></h1>
<div class="box">
  <form method="post">
    <input type="hidden" name="vehicle_id" value="<?= $id ?>">
    <div class="row">
      <div><label>Name *</label><input type="text" name="name" value="<?= e($v['name']) ?>" required></div>
      <div><label>Category *</label><select name="category">
        <option value="car" <?= $v['category'] === 'car' ? 'selected' : '' ?>>Car</option>
        <option value="motorcycle" <?= $v['category'] === 'motorcycle' ? 'selected' : '' ?>>Motorcycle</option></select></div>
    </div>
    <div class="row">
      <div><label>Brand *</label><input type="text" name="brand" value="<?= e($v['brand']) ?>" required></div>
      <div><label>Model *</label><input type="text" name="model" value="<?= e($v['model']) ?>" required></div>
    </div>
    <div class="row">
      <div><label>Registration No *</label><input type="text" name="registration_no" value="<?= e($v['registration_no']) ?>" required></div>
      <div><label>Rent per Day (৳) *</label><input type="number" step="0.01" min="1" name="rent_per_day" value="<?= e($v['rent_per_day']) ?>" required></div>
    </div>
    <div class="row">
      <div><label>Status</label><select name="status">
        <option value="available" <?= $v['status'] === 'available' ? 'selected' : '' ?>>Available</option>
        <option value="unavailable" <?= $v['status'] === 'unavailable' ? 'selected' : '' ?>>Unavailable</option></select></div>
      <div><label>Image file name (saved in assets/images)</label><input type="text" name="image" value="<?= e($v['image']) ?>" placeholder="e.g. axio.jpg"></div>
    </div>
    <label>Description</label><textarea name="description" rows="2"><?= e($v['description']) ?></textarea>
    <button class="btn" type="submit"><?= $id > 0 ? 'Update Vehicle' : 'Add Vehicle' ?></button>
    <a class="btn gray" href="manage-vehicles.php">Cancel</a>
  </form>
</div>
<?php admin_footer(); ?>

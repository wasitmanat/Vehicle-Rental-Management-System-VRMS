<?php
// Booking: choose dates -> calculate cost -> INSERT into bookings (status = pending)
require 'includes/db.php';
require 'includes/layout.php';
require_customer();

$vehicle_id = (int)($_GET['id'] ?? $_POST['vehicle_id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM vehicles WHERE vehicle_id=?");
$stmt->bind_param("i", $vehicle_id);
$stmt->execute();
$vehicle = $stmt->get_result()->fetch_assoc();

if (!$vehicle || $vehicle['status'] !== 'available') {
    flash('error', 'Sorry, this vehicle is not available.');
    go('vehicles.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickup = $_POST['pickup_date'] ?? '';
    $return = $_POST['return_date'] ?? '';

    if ($pickup === '' || $return === '') {
        $error = "Please choose both dates.";
    } elseif ($pickup < date('Y-m-d')) {
        $error = "Pickup date cannot be in the past.";
    } elseif ($return <= $pickup) {
        $error = "Return date must be after the pickup date.";
    } else {
        // total days = difference between the two dates, total cost = days x rent per day
        $days  = (int)((strtotime($return) - strtotime($pickup)) / 86400);
        $total = $days * $vehicle['rent_per_day'];

        $ins = $conn->prepare("INSERT INTO bookings (customer_id, vehicle_id, pickup_date, return_date, total_days, total_amount) VALUES (?,?,?,?,?,?)");
        $ins->bind_param("iissid", $_SESSION['customer_id'], $vehicle_id, $pickup, $return, $days, $total);
        if ($ins->execute()) {
            flash('success', "Booking submitted! Total: " . money($total) . " for $days day(s). Waiting for admin confirmation.");
            go('my-bookings.php');
        }
        $error = "Could not save booking. Please try again.";
    }
}
page_header('Book Vehicle');
?>
<div class="box form-box">
  <h1>Book: <?= e($vehicle['name']) ?></h1>
  <p class="muted"><?= e(ucfirst($vehicle['category'])) ?> &middot; <?= e($vehicle['brand']) ?> <?= e($vehicle['model']) ?></p>
  <div class="price"><?= money($vehicle['rent_per_day']) ?> / day</div>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="vehicle_id" value="<?= $vehicle['vehicle_id'] ?>">
    <label>Pickup Date</label>
    <input type="date" name="pickup_date" min="<?= date('Y-m-d') ?>" value="<?= e($_POST['pickup_date'] ?? '') ?>" required>
    <label>Return Date</label>
    <input type="date" name="return_date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= e($_POST['return_date'] ?? '') ?>" required>
    <button class="btn" type="submit">Submit Booking</button>
    <a class="btn gray" href="vehicles.php">Cancel</a>
  </form>
  <p class="muted" style="margin-top:12px">Total cost = number of days &times; rent per day.</p>
</div>
<?php page_footer(); ?>

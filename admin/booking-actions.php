<?php
// Handles the Confirm and Cancel buttons of manage-bookings.php
// Each action changes TWO tables, so we use a MySQL TRANSACTION (all or nothing).
require '../includes/db.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('manage-bookings.php');

$id     = (int)$_POST['booking_id'];
$action = $_POST['action'] ?? '';

$stmt = $conn->prepare("SELECT b.vehicle_id, b.status, v.status AS vehicle_status
                        FROM bookings b JOIN vehicles v ON v.vehicle_id=b.vehicle_id WHERE b.booking_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();

if (!$b) {
    flash('error', 'Booking not found.');
} elseif ($action === 'confirm' && $b['status'] === 'pending') {
    if ($b['vehicle_status'] !== 'available') {
        flash('error', 'Vehicle is not available right now, so the booking cannot be confirmed.');
    } else {
        $conn->begin_transaction();
        $u1 = $conn->prepare("UPDATE bookings SET status='confirmed' WHERE booking_id=?");
        $u1->bind_param("i", $id);
        $u2 = $conn->prepare("UPDATE vehicles SET status='unavailable' WHERE vehicle_id=?");
        $u2->bind_param("i", $b['vehicle_id']);
        if ($u1->execute() && $u2->execute()) { $conn->commit(); flash('success', "Booking #$id confirmed. Vehicle marked unavailable."); }
        else { $conn->rollback(); flash('error', 'Could not confirm booking.'); }
    }
} elseif ($action === 'cancel' && in_array($b['status'], ['pending', 'confirmed'])) {
    $conn->begin_transaction();
    $u1 = $conn->prepare("UPDATE bookings SET status='cancelled' WHERE booking_id=?");
    $u1->bind_param("i", $id);
    $ok = $u1->execute();
    if ($ok && $b['status'] === 'confirmed') {          // a confirmed booking had locked the vehicle, free it again
        $u2 = $conn->prepare("UPDATE vehicles SET status='available' WHERE vehicle_id=?");
        $u2->bind_param("i", $b['vehicle_id']);
        $ok = $u2->execute();
    }
    if ($ok) { $conn->commit(); flash('success', "Booking #$id cancelled."); }
    else { $conn->rollback(); flash('error', 'Could not cancel booking.'); }
} else {
    flash('error', 'That action is not allowed for this booking status.');
}
go('manage-bookings.php');

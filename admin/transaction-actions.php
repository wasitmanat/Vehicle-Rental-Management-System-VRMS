<?php
// Saves the Payments and Returns forms: add_payment, mark_paid, add_return
// A return changes THREE tables, so it runs inside a MySQL TRANSACTION (all or nothing).
require '../includes/db.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('dashboard.php');
$action = $_POST['action'] ?? '';

if ($action === 'add_payment') {
    $booking_id = (int)$_POST['booking_id'];
    $txn    = trim($_POST['transaction_id']);
    $amount = (float)$_POST['amount'];
    if ($booking_id <= 0 || $txn === '' || $amount <= 0) {
        flash('error', 'Select a booking, enter a transaction ID and an amount above 0.');
    } else {
        $stmt = $conn->prepare("INSERT INTO payments (booking_id, transaction_id, amount, payment_method, payment_status) VALUES (?,?,?,?,?)");
        $stmt->bind_param("isdss", $booking_id, $txn, $amount, $_POST['payment_method'], $_POST['payment_status']);
        if ($stmt->execute()) flash('success', "Payment $txn recorded.");
        else flash('error', 'Could not save payment (transaction ID must be unique).');
    }
    go('manage-payments.php');
}

if ($action === 'mark_paid') {
    $pid = (int)$_POST['payment_id'];
    $stmt = $conn->prepare("UPDATE payments SET payment_status='paid' WHERE payment_id=?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    flash('success', 'Payment marked as paid.');
    go('manage-payments.php');
}

if ($action === 'add_return') {
    $booking_id = (int)$_POST['booking_id'];
    $date = $_POST['actual_return_date'] ?? '';
    $stmt = $conn->prepare("SELECT vehicle_id FROM bookings WHERE booking_id=? AND status='confirmed'");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $b = $stmt->get_result()->fetch_assoc();

    if (!$b || $date === '') {
        flash('error', 'Select a confirmed booking and a return date.');
    } else {
        $remarks = trim($_POST['remarks']);
        $conn->begin_transaction();
        $s1 = $conn->prepare("INSERT INTO returns (booking_id, actual_return_date, vehicle_condition, remarks) VALUES (?,?,?,?)");
        $s1->bind_param("isss", $booking_id, $date, $_POST['vehicle_condition'], $remarks);
        $s2 = $conn->prepare("UPDATE bookings SET status='completed' WHERE booking_id=?");
        $s2->bind_param("i", $booking_id);
        $s3 = $conn->prepare("UPDATE vehicles SET status='available' WHERE vehicle_id=?");
        $s3->bind_param("i", $b['vehicle_id']);
        if ($s1->execute() && $s2->execute() && $s3->execute()) { $conn->commit(); flash('success', "Return recorded. Booking #$booking_id is completed."); }
        else { $conn->rollback(); flash('error', 'Could not record the return. Nothing was changed.'); }
    }
    go('manage-returns.php');
}
go('dashboard.php');

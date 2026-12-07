<?php
// ===== db.php : database connection + helper functions (every page includes this) =====
session_start();
mysqli_report(MYSQLI_REPORT_OFF);   // we check errors ourselves (beginner friendly)

$conn = new mysqli("localhost", "root", "", "vehicle_rental_db");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Demo admin login (kept simple for the lab project)
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123');

// Print text safely inside HTML
function e($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }

// Money and status badges used on many pages
function money($amount) { return '৳' . number_format($amount, 2); }
function badge($status) { return "<span class='badge b-" . e($status) . "'>" . e($status) . "</span>"; }

// Jump to another page
function go($url) { header("Location: $url"); exit; }

// One-time message shown after a redirect
function flash($type, $msg) { $_SESSION['flash'] = [$type, $msg]; }
function show_flash() {
    if (isset($_SESSION['flash'])) {
        list($type, $msg) = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo "<div class='alert $type'>" . e($msg) . "</div>";
    }
}

// Page protection: send visitors to the login page if they are not logged in
function require_customer() { if (!isset($_SESSION['customer_id'])) go('login.php'); }
function require_admin()    { if (!isset($_SESSION['admin'])) go('login.php'); }

// Run a query that returns one number (COUNT, SUM...)
function one_value($conn, $sql) {
    $r = $conn->query($sql);
    $row = $r ? $r->fetch_row() : [0];
    return $row[0] ?? 0;
}

// Vehicle picture: the photo if the file exists, otherwise an emoji
function vehicle_pic($v) {
    if (!empty($v['image']) && file_exists('assets/images/' . $v['image'])) {
        return "<img src='assets/images/" . e($v['image']) . "' alt='" . e($v['name']) . "'>";
    }
    return $v['category'] === 'car' ? '🚗' : '🏍️';
}

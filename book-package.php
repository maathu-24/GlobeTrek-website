<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$base = "";
require_login('customer');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: packages.php");
    exit;
}

$package_id  = (int)($_POST['package_id'] ?? 0);
$travel_date = clean($conn, $_POST['travel_date'] ?? '');
$num_people  = (int)($_POST['num_people'] ?? 1);
$user_id     = (int)$_SESSION['user_id'];

// ---- Basic validation / error handling ----
if ($package_id <= 0 || $travel_date === '' || $num_people < 1) {
    flash_message("Please fill in all booking fields correctly.", "error");
    header("Location: package-details.php?id=$package_id");
    exit;
}

$today = date('Y-m-d');
if ($travel_date < $today) {
    flash_message("Travel date cannot be in the past.", "error");
    header("Location: package-details.php?id=$package_id");
    exit;
}

$pkg_result = mysqli_query($conn, "SELECT * FROM packages WHERE id = $package_id");
if (!$pkg_result || mysqli_num_rows($pkg_result) === 0) {
    flash_message("The selected package could not be found.", "error");
    header("Location: packages.php");
    exit;
}
$pkg = mysqli_fetch_assoc($pkg_result);
$total_price = $pkg['price'] * $num_people;

$sql = "INSERT INTO bookings (user_id, package_id, travel_date, num_people, total_price)
        VALUES ($user_id, $package_id, '$travel_date', $num_people, $total_price)";

if (mysqli_query($conn, $sql)) {
    flash_message("Booking submitted! Our staff will confirm it shortly.", "success");
    header("Location: dashboard.php");
} else {
    flash_message("Something went wrong while creating your booking. Please try again.", "error");
    header("Location: package-details.php?id=$package_id");
}
exit;

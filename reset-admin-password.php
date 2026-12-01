<?php
// ============================================================
// ONE-TIME SETUP SCRIPT
// Run this once in your browser (http://localhost/GlobeTrek/reset-admin-password.php)
// to correctly hash the admin password for your PHP version.
// Delete this file afterwards for security.
// ============================================================
require_once 'includes/db.php';

$new_password = "admin123";
$hashed = password_hash($new_password, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password = '$hashed' WHERE email = 'admin@globetrek.com'";

if (mysqli_query($conn, $sql)) {
    echo "Admin password has been set successfully.<br>";
    echo "Login with: admin@globetrek.com / admin123<br>";
    echo "<strong>Please delete this file (reset-admin-password.php) now.</strong>";
} else {
    echo "Error: " . mysqli_error($conn);
}

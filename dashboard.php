<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "My Dashboard";
$base = "";
require_login('customer');

$user_id = (int)$_SESSION['user_id'];

$sql = "SELECT bookings.*, packages.title, packages.destination
        FROM bookings
        JOIN packages ON bookings.package_id = packages.id
        WHERE bookings.user_id = $user_id
        ORDER BY bookings.created_at DESC";
$result = mysqli_query($conn, $sql);

include 'includes/header.php';
?>

<section class="container section">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>

    <?php show_flash(); ?>

    <h2>My Bookings</h2>

    <?php if (!$result || mysqli_num_rows($result) === 0): ?>
        <p>You haven't booked any trips yet. <a href="packages.php">Browse packages</a>.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Package</th>
                    <th>Destination</th>
                    <th>Travel Date</th>
                    <th>People</th>
                    <th>Total Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($b = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($b['title']); ?></td>
                        <td><?php echo htmlspecialchars($b['destination']); ?></td>
                        <td><?php echo htmlspecialchars($b['travel_date']); ?></td>
                        <td><?php echo (int)$b['num_people']; ?></td>
                        <td>$<?php echo number_format($b['total_price'], 2); ?></td>
                        <td><span class="status status-<?php echo strtolower($b['status']); ?>"><?php echo htmlspecialchars($b['status']); ?></span></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>

<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Transport";
$base = "";
$result = mysqli_query($conn, "SELECT * FROM transport ORDER BY id DESC");
include 'includes/header.php';
?>

<section class="container section">
    <h1>Transportation Services</h1>
    <p>Reliable transport options to get you around during your trip.</p>

    <div class="grid-3">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($row['vehicle_type']); ?></h3>
                <p class="destination"><?php echo htmlspecialchars($row['provider']); ?></p>
                <p>Route: <?php echo htmlspecialchars($row['route']); ?></p>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <p class="price">$<?php echo number_format($row['price'], 2); ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

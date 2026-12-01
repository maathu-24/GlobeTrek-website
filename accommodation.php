<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Accommodation";
$base = "";
$result = mysqli_query($conn, "SELECT * FROM accommodations ORDER BY id DESC");
include 'includes/header.php';
?>

<section class="container section">
    <h1>Accommodation</h1>
    <p>Browse our recommended places to stay across Sri Lanka.</p>

    <div class="grid-3">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p class="destination"><?php echo htmlspecialchars($row['location']); ?> &middot; <?php echo htmlspecialchars($row['type']); ?></p>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <p class="price">$<?php echo number_format($row['price_per_night'], 2); ?> / night</p>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

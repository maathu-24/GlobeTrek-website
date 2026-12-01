<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Travel Guides";
$base = "";
$result = mysqli_query($conn, "SELECT * FROM travel_guides ORDER BY id DESC");
include 'includes/header.php';
?>

<section class="container section">
    <h1>Travel Guides</h1>
    <p>Helpful tips to make the most of your trip.</p>

    <div class="grid-2">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p class="destination"><?php echo htmlspecialchars($row['destination']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$base = "";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysqli_query($conn, "SELECT * FROM packages WHERE id = $id");

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: packages.php");
    exit;
}
$pkg = mysqli_fetch_assoc($result);
$page_title = $pkg['title'];

include 'includes/header.php';
?>

<section class="container section">
    <a href="packages.php" class="back-link">&larr; Back to Packages</a>
    <h1><?php echo htmlspecialchars($pkg['title']); ?></h1>
    <p class="destination"><?php echo htmlspecialchars($pkg['destination']); ?></p>

    <div class="details-grid">
        <div class="details-main">
            <h3>Description</h3>
            <p><?php echo nl2br(htmlspecialchars($pkg['description'])); ?></p>

            <h3>Activities</h3>
            <p><?php echo nl2br(htmlspecialchars($pkg['activities'])); ?></p>
        </div>

        <div class="details-side card">
            <p class="price">$<?php echo number_format($pkg['price'], 2); ?></p>
            <p><?php echo (int)$pkg['duration_days']; ?> Days</p>

            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer'): ?>
                <form action="book-package.php" method="post" class="booking-form">
                    <input type="hidden" name="package_id" value="<?php echo (int)$pkg['id']; ?>">

                    <label for="travel_date">Travel Date</label>
                    <input type="date" name="travel_date" id="travel_date" required>

                    <label for="num_people">Number of People</label>
                    <input type="number" name="num_people" id="num_people" min="1" value="1" required>

                    <button type="submit" class="btn-primary">Book Now</button>
                </form>
            <?php elseif (!isset($_SESSION['user_id'])): ?>
                <p>Please <a href="login.php">login</a> or <a href="register.php">register</a> to book this package.</p>
            <?php else: ?>
                <p>Only customer accounts can make bookings.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

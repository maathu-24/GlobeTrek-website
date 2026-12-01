<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Home";
$base = "";

// Fetch a few featured packages for the homepage
$result = mysqli_query($conn, "SELECT * FROM packages ORDER BY id DESC LIMIT 3");

include 'includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <h1>Discover the World with GlobeTrek Adventures</h1>
        <p>Handpicked tour packages, comfortable stays, and unforgettable experiences.</p>
        <a href="packages.php" class="btn-primary">Explore Packages</a>
    </div>
</section>

<section class="container section">
    <h2 class="section-title">Why Choose Us</h2>
    <div class="grid-3">
        <div class="card">
            <h3>Trusted Packages</h3>
            <p>Carefully curated itineraries covering the best destinations in Sri Lanka.</p>
        </div>
        <div class="card">
            <h3>Easy Booking</h3>
            <p>Register, browse, and book your trip online in just a few clicks.</p>
        </div>
        <div class="card">
            <h3>24/7 Support</h3>
            <p>Our travel agency staff are ready to help with any queries you may have.</p>
        </div>
    </div>
</section>

<section class="container section">
    <h2 class="section-title">Featured Tour Packages</h2>
    <div class="grid-3">
        <?php while ($pkg = mysqli_fetch_assoc($result)): ?>
            <div class="card package-card">
                <h3><?php echo htmlspecialchars($pkg['title']); ?></h3>
                <p class="destination"><?php echo htmlspecialchars($pkg['destination']); ?></p>
                <p><?php echo htmlspecialchars(substr($pkg['description'], 0, 90)); ?>...</p>
                <p class="price">$<?php echo number_format($pkg['price'], 2); ?> / <?php echo (int)$pkg['duration_days']; ?> days</p>
                <a href="package-details.php?id=<?php echo (int)$pkg['id']; ?>" class="btn-secondary">View Details</a>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

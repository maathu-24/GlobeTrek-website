<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Tour Packages";
$base = "";

// ---- Search functionality ----
$search = isset($_GET['search']) ? clean($conn, $_GET['search']) : '';

if ($search !== '') {
    $sql = "SELECT * FROM packages WHERE title LIKE '%$search%' OR destination LIKE '%$search%' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM packages ORDER BY id DESC";
}
$result = mysqli_query($conn, $sql);

if (!$result) {
    $error = "Something went wrong while searching. Please try again.";
}

include 'includes/header.php';
?>

<section class="container section">
    <h1>Tour Packages</h1>

    <form action="packages.php" method="get" class="search-form">
        <input type="text" name="search" placeholder="Search by destination or package name..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn-primary">Search</button>
    </form>

    <?php if (isset($error)): ?>
        <p class="alert alert-error"><?php echo $error; ?></p>
    <?php endif; ?>

    <div class="grid-3">
        <?php if (mysqli_num_rows($result) === 0): ?>
            <p>No packages found matching your search.</p>
        <?php endif; ?>

        <?php while ($pkg = mysqli_fetch_assoc($result)): ?>
            <div class="card package-card">
                <h3><?php echo htmlspecialchars($pkg['title']); ?></h3>
                <p class="destination"><?php echo htmlspecialchars($pkg['destination']); ?></p>
                <p><?php echo htmlspecialchars(substr($pkg['description'], 0, 100)); ?>...</p>
                <p class="price">$<?php echo number_format($pkg['price'], 2); ?> / <?php echo (int)$pkg['duration_days']; ?> days</p>
                <a href="package-details.php?id=<?php echo (int)$pkg['id']; ?>" class="btn-secondary">View Details</a>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

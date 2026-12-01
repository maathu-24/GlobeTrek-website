<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "About Us";
$base = "";
include 'includes/header.php';
?>

<section class="container section">
    <h1>About GlobeTrek Adventures</h1>
    <p>GlobeTrek Adventures is a newly established travel and tourism company based in Negombo, Sri Lanka.
    We are dedicated to providing customers with an easy and efficient way to plan and book their trips,
    showcasing the best tour packages, accommodation options, transportation services, and travel guides
    that Sri Lanka has to offer.</p>

    <div class="grid-3">
        <div class="card">
            <h3>Our Mission</h3>
            <p>To make travel planning simple, transparent, and enjoyable for every customer.</p>
        </div>
        <div class="card">
            <h3>Our Team</h3>
            <p>Experienced travel agency staff who coordinate with hotels and transport providers to ensure a smooth trip.</p>
        </div>
        <div class="card">
            <h3>Our Promise</h3>
            <p>Secure bookings, honest pricing, and responsive support at every step of your journey.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

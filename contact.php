<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Contact Us";
$base = "";
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = clean($conn, $_POST['name'] ?? '');
    $email   = clean($conn, $_POST['email'] ?? '');
    $subject = clean($conn, $_POST['subject'] ?? '');
    $message = clean($conn, $_POST['message'] ?? '');
    $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 'NULL';

    if ($name === '' || $email === '' || $message === '') {
        $errors[] = "Please fill in your name, email, and message.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO queries (user_id, name, email, subject, message) VALUES ($user_id, '$name', '$email', '$subject', '$message')";
        if (mysqli_query($conn, $sql)) {
            $success = true;
        } else {
            $errors[] = "Something went wrong submitting your query. Please try again.";
        }
    }
}

include 'includes/header.php';
?>

<section class="container section narrow">
    <h1>Contact Us</h1>
    <p>Have a question about a trip? Send us a message and our staff will get back to you.</p>

    <?php if ($success): ?>
        <p class="alert alert-success">Thank you! Your query has been submitted.</p>
    <?php endif; ?>

    <?php foreach ($errors as $err): ?>
        <p class="alert alert-error"><?php echo htmlspecialchars($err); ?></p>
    <?php endforeach; ?>

    <form action="contact.php" method="post" class="form-box">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($_SESSION['full_name'] ?? ($_POST['name'] ?? '')); ?>" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

        <label for="subject">Subject</label>
        <input type="text" name="subject" id="subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">

        <label for="message">Message</label>
        <textarea name="message" id="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>

        <button type="submit" class="btn-primary">Submit Query</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>

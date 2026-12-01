<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Register";
$base = "";

// If already logged in, no need to register again
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = clean($conn, $_POST['full_name'] ?? '');
    $email     = clean($conn, $_POST['email'] ?? '');
    $phone     = clean($conn, $_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    // ---- Validation ----
    if ($full_name === '' || $email === '' || $password === '') {
        $errors[] = "Please fill in all required fields.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        // Check if email already exists
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if ($check && mysqli_num_rows($check) > 0) {
            $errors[] = "An account with this email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (full_name, email, password, phone, role) VALUES ('$full_name', '$email', '$hashed', '$phone', 'customer')";

            if (mysqli_query($conn, $sql)) {
                flash_message("Registration successful! Please log in.", "success");
                header("Location: login.php");
                exit;
            } else {
                $errors[] = "Something went wrong while creating your account. Please try again.";
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="container section narrow">
    <h1>Create an Account</h1>

    <?php foreach ($errors as $err): ?>
        <p class="alert alert-error"><?php echo htmlspecialchars($err); ?></p>
    <?php endforeach; ?>

    <form action="register.php" method="post" class="form-box">
        <label for="full_name">Full Name</label>
        <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

        <label for="phone">Phone Number</label>
        <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <label for="confirm_password">Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" required>

        <button type="submit" class="btn-primary">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a>.</p>
</section>

<?php include 'includes/footer.php'; ?>

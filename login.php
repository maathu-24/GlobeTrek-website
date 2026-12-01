<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Login";
$base = "";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean($conn, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = "Please enter both email and password.";
    } else {
        $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");

        if ($result && mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role']      = $user['role'];

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header("Location: admin/dashboard.php");
                } elseif ($user['role'] === 'staff') {
                    header("Location: staff/dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit;
            } else {
                $errors[] = "Incorrect email or password.";
            }
        } else {
            $errors[] = "Incorrect email or password.";
        }
    }
}

include 'includes/header.php';
?>

<section class="container section narrow">
    <h1>Login</h1>

    <?php show_flash(); ?>

    <?php foreach ($errors as $err): ?>
        <p class="alert alert-error"><?php echo htmlspecialchars($err); ?></p>
    <?php endforeach; ?>

    <form action="login.php" method="post" class="form-box">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <button type="submit" class="btn-primary">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register here</a>.</p>
</section>

<?php include 'includes/footer.php'; ?>

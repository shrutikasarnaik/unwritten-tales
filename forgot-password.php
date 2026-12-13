<?php
session_start();
include('config.php');

if (isset($_POST['reset'])) {
    $email = $_POST['email'];

    // Check if email exists in the database
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        // Generate a unique token and send the email
        $token = bin2hex(random_bytes(50));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $query = "INSERT INTO password_resets (email, token, expiry) VALUES ('$email', '$token', '$expiry')";
        mysqli_query($conn, $query);

        // Send email with reset link (using PHP mail function or SMTP)
        mail($email, "Password Reset", "Click this link to reset your password: http://yourwebsite.com/reset-password.php?token=$token");

        $_SESSION['message'] = 'Check your email for a password reset link.';
        header('Location: login.php');
    } else {
        $_SESSION['error'] = 'Email not found.';
    }
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="forgot-password-container">
        <form action="forgot-password.php" method="POST">
            <h2>Forgot Password</h2>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <label for="email">Enter your email:</label>
            <input type="email" name="email" required>

            <button type="submit" name="reset">Send Reset Link</button>
        </form>
    </div>
    <script src="reading-mode.js"></script>
</body>
</html>

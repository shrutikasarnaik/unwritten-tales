<?php
session_start();
require 'config.php'; // Database connection

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $hashed_password);
            $stmt->fetch();
            
            if (password_verify($password, $hashed_password)) {
                $_SESSION["user_id"] = $user_id;
                header("Location: index.php"); // Redirect to homepage
                exit();
            } else {
                $error = "Invalid email or password!";
            }
        } else {
            $error = "No account found with this email!";
        }
        $stmt->close();
    } else {
        $error = "Please enter both email and password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Unwritten Tales</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General Body Styling */
        body {
            font-family: 'Georgia', serif;
            background-color: #ffffff; /* White background */
            color: #000000; /* Black text */
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Main Container for all the page content */
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Styling for the Circular Logo */
        .logo {
            width: 150px;            /* Set the size of the logo */
            height: 150px;           /* Set the size of the logo */
            border-radius: 50%;      /* Makes the logo circular */
            background-image: url('logo.jpg');  /* Your logo image */
            background-size: cover; /* Ensures the logo image covers the entire div */
            background-position: center; /* Centers the logo image */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3); /* Optional: Adds shadow around the logo */
            margin-bottom: 20px; /* Space between the logo and form */
        }

        /* Styling for the Login Form */
        .login-form {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            border: 1px solid #000000; /* Border for the form */
        }

        .login-form h1 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: #000000; /* Black heading */
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 1rem;
            color: #000000; /* Black text for labels */
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            border: 1px solid #d0d0d0;
            border-radius: 5px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            border-color: #000000; /* Black border on focus */
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        }

        .login-button {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            color: white;
            background-color: #000000; /* Black button */
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .login-button:hover {
            background-color: #333333; /* Dark gray button on hover */
        }

        .signup-link {
            margin-top: 20px;
        }

        .signup-link a {
            color: #000000; /* Black text for the signup link */
            text-decoration: none;
            font-weight: bold;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        /* Error message styling */
        .error-message {
            color: red;
            font-size: 0.9rem;
            text-align: center;
            margin-top: 10px;
        }

        /* Back to homepage link */
        .back-to-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-to-home a {
            color: #000000; /* Black text for back to homepage link */
            text-decoration: none;
            font-weight: bold;
        }

        .back-to-home a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo"></div>

        <div class="login-form">
            <h1>Login</h1>
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="login-button">Log In</button>
                
                <?php if (!empty($error)): ?>
                    <div class="error-message"><?= $error ?></div>
                <?php endif; ?>
            </form>
            <div class="signup-link">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </div>
            <div class="back-to-home">
                <a href="index.php">Back to Homepage</a>
            </div>
        </div>
    </div>
    <script src="reading-mode.js"></script>
</body>
</html>

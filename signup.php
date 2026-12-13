<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Unwritten Tales</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General Body Styling */
        body {
            font-family: 'Georgia', serif;
            background-color: #f4f4f4;
            color: #333;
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
            margin-bottom: 20px; /* Adds space between the logo and the sign-up form */
        }

        /* Styling for the Sign-Up Form */
        .signup-form {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        .signup-form h1 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: #6C4F37;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 1rem;
            color: #333;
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
            border-color: #6C4F37;
            box-shadow: 0 0 5px rgba(108, 79, 55, 0.3);
        }

        .signup-button {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            color: white;
            background-color: #6C4F37;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .signup-button:hover {
            background-color: #8B6F4D;
        }

        .login-link {
            margin-top: 20px;
        }

        .login-link a {
            color: #6C4F37;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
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
            color: #6C4F37;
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
        <!-- Logo Placeholder -->
        <div class="logo"></div>

        <!-- Sign-Up Form -->
        <div class="signup-form">
            <h1>Create Account</h1>
            <form id="signup-form" action="signup_process.php" method="POST" onsubmit="return validateForm()">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm your password" required>
                </div>
                <button type="submit" class="signup-button">Sign Up</button>
                <div class="error-message" id="error-message"></div>
            </form>
            <div class="login-link">
                Already have an account? <a href="login.php">Log In</a>
            </div>

            <!-- Link to go back to the homepage -->
            <div class="back-to-home">
                <a href="index.php">Back to Homepage</a>
            </div>
        </div>
    </div>

    <script>
        function validateForm() {
            var password = document.getElementById("password").value;
            var confirmPassword = document.getElementById("confirm-password").value;
            var errorMessage = document.getElementById("error-message");

            // Check if passwords match
            if (password !== confirmPassword) {
                errorMessage.textContent = "Passwords do not match!";
                return false; // Prevent form submission
            }

            // Validate email format (simple validation)
            var email = document.getElementById("email").value;
            var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            if (!email.match(emailPattern)) {
                errorMessage.textContent = "Please enter a valid email address.";
                return false; // Prevent form submission
            }

            // Clear error message if validations pass
            errorMessage.textContent = "";
            return true;
        }
    </script>
    <script src="reading-mode.js"></script>
</body>
</html>

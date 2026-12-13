<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css"> <!-- Link to your CSS file -->
    <script defer src="reading-mode.js"></script> <!-- Link to JavaScript file -->
    <style>
        body {
            transition: background 0.3s, color 0.3s;
        }

        .dark-mode {
            background-color: #121212;
            color: #ffffff;
        }

        /* Navbar Styles */
        .settings-container {
            position: relative;
        }

        .settings-menu {
            position: absolute;
            top: 40px;
            right: 0;
            background: white;
            padding: 10px;
            border-radius: 5px;
            display: none;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .settings-container:hover .settings-menu {
            display: block; /* Shows menu when hovered */
        }

        .settings-menu button,
        .settings-menu select,
        .settings-menu input {
            margin: 5px 0;
            padding: 5px;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <a href="index.php">
            <img src="logo.jpg" alt="Unwritten Tales Logo">
        </a>
    </div>
    <nav>
        <ul class="nav-list">
            <li class="dropdown">
                <a href="#" class="dropbtn">Browse</a>
                <div class="dropdown-content">
                    <a href="fiction.php">Fiction</a>
                    <a href="nonfiction.php">Non-Fiction</a>
                    <a href="mystery.php">Mystery</a>
                    <a href="historical.php">Historical</a>
                    <a href="biography.php">Biography</a>
                </div>
            </li>
            <li><a href="library.php">Library</a></li>
            <li><a href="write.php">Write</a></li>
            <li class="settings-container">
                <a href="#" class="dropbtn">Settings</a>
                <div class="settings-menu" id="settingsMenu">
                <button id="dark-mode-toggle">Toggle Dark Mode</button>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const darkModeToggle = document.getElementById("dark-mode-toggle");
        const body = document.body;

        // Apply dark mode if enabled in localStorage
        if (localStorage.getItem("darkMode") === "enabled") {
            body.classList.add("dark-mode");
        }

        darkModeToggle.addEventListener("click", function () {
            body.classList.toggle("dark-mode");

            // Save dark mode state
            if (body.classList.contains("dark-mode")) {
                localStorage.setItem("darkMode", "enabled");
            } else {
                localStorage.setItem("darkMode", "disabled");
            }
        });
    });
</script>

                    <label for="fontSelect">Font:</label>
                    <select id="fontSelect" onchange="changeFont(this.value)">
                        <option value="Arial">Arial</option>
                        <option value="Georgia">Georgia</option>
                        <option value="Courier New">Courier New</option>
                    </select>
                    <label for="textSize">Text Size:</label>
                    <input type="range" id="textSize" min="12" max="24" value="16" onchange="changeTextSize(this.value)">
                </div>
            </li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="trypremium.php">Try Premium</a></li>
                <li><a href="signup.php">Sign Up</a></li>
                <li><a href="login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

</body>
</html>

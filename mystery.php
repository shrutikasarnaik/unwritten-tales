<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mystery - Unwritten Tales</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General Styling */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #222;
            padding: 20px;
            color: white;
        }

        .logo img {
    width: 50px; /* Adjust the size as needed */
    height: 50px; /* Ensure the logo maintains a square aspect ratio */
    border-radius: 50%; /* Makes the image circular */
    object-fit: cover; /* Ensures the image fills the circle without distorting */
}

        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            text-align: center;
        }

        nav ul li {
            display: inline-block;
            margin: 0 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            text-transform: uppercase;
            font-weight: bold;
            padding: 10px;
            display: inline-block;
            transition: all 0.3s ease;
        }

        nav ul li a:hover {
            background-color: #6C4F37;
            border-radius: 5px;
        }

        /* Genre Section */
        .genre-container {
            padding: 50px 20px;
            background-color: #fff;
            flex-grow: 1; /* Makes the genre section grow to fill remaining space */
        }

        h2 {
            text-align: center;
            font-size: 28px;
            color: #333;
            margin-bottom: 40px;
        }

        /* Book Item Styling */
        .book-list {
            display: flex;
            justify-content: space-around;
            gap: 30px; /* Adds spacing between books */
            flex-wrap: wrap; /* Allows wrapping on smaller screens */
            justify-content: center; /* Centers books */
        }

        .book-item {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 30%;
            padding: 15px;
            text-align: center;
            transition: transform 0.3s ease;
            height: 450px; /* Increased height to accommodate longer description */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .book-item img {
            width: 100%;
            height: 220px; /* Height adjusted for better visibility */
            object-fit: contain; /* Ensures the entire image is visible */
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .book-item h4 {
            font-size: 16px;
            color: #333;
        }

        .book-item p {
            font-size: 14px;
            color: #777;
            margin-bottom: 15px;
            height: auto;  /* Allow description to adjust dynamically */
            overflow: hidden;
        }

        .book-item a {
            background-color: #6C4F37;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: auto;
            text-align: center;
        }

        .book-item a:hover {
            background-color: #8B6F4D;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .book-item {
                width: 45%; /* Adjust width on medium screens */
            }
        }

        @media (max-width: 480px) {
            .book-item {
                width: 100%; /* Adjust width to 100% on mobile screens */
            }
        }

        footer {
            background-color: #222;
            color: white;
            text-align: center;
            padding: 10px 15px; /* Reduced padding */
            margin-top: auto;
            font-size: 14px;
        }

        footer .footer-links {
            margin: 5px 0;
        }

        footer .footer-links a {
            color: #aaa;
            text-decoration: none;
            margin: 0 10px;
            font-size: 14px;
        }

        footer .footer-links a:hover {
            color: white;
        }

        footer .social-icons {
            margin-top: 5px;
        }

        footer .social-icons a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
            font-size: 18px;
        }

        footer .social-icons a:hover {
            color: #6C4F37;
        }

    </style>
</head>
<body>

    <!-- Header Section -->
    <?php include 'navbar.php'; ?>
    <!-- Genre Section -->
    <section class="genre-container">
        <h2>Mystery Books</h2>

        <div class="book-list">
            <!-- Book Item 1 -->
            <div class="book-item">
                <img src="book 12.jpeg" alt="Mystery Book 1">
                <h4>As Good As Dead</h4>
                <p>Pip is about to head to college, but she is still haunted by the way her last investigation ended..</p>
                <a href="read-book-1.php">Read</a>
            </div>

            <!-- Book Item 2 -->
            <div class="book-item">
                <img src="book 13.jpeg" alt="Mystery Book 2">
                <h4>The Secrets Never Die</h4>
                <p> teenaged, Sam and his close-knit friend group. They have an annual tradition of holding private funerals for their secrets at an abandoned hut in the woods, which they call the Dark Place. Suddenly, those secrets are coming back to haunt them in eerie and unexpected ways.
                    .</p>
                <a href="read-book-2.php">Read</a>
            </div>

            <!-- Book Item 3 -->
            <div class="book-item">
                <img src="book 14.jpeg" alt="Mystery Book 3">
                <h4>The London Murders</h4>
                <p>a unique guidebook that explores the darker side of London? s history, pinpointing the exact locations of the bloodiest, most intriguing and sinister murders..</p>
                <a href="read-book-3.php">Read</a>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer>
        <p>&copy; 2025 Unwritten Tales. All rights reserved.</p>
        <div class="footer-links">
            <a href="index.php">Home</a> |
            <a href="about.php">About</a> |
            <a href="contact.php">Contact</a> |
            <a href="privacy.php">Privacy Policy</a>
        </div>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
    </footer>
    <script src="reading-mode.js"></script>
</body>
</html>

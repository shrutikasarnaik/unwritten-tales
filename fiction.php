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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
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
            flex-grow: 1;
        }

        h2 {
            text-align: center;
            font-size: 28px;
            color: #333;
            margin-bottom: 40px;
        }

        /* Book List Styling */
        .book-list {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }

        /* Book Item Styling */
        .book-item {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 30%;
            padding: 15px;
            text-align: center;
            transition: transform 0.3s ease;
            height: 450px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .book-item img {
            width: 100%;
            height: 220px;
            object-fit: contain;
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
            height: auto;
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
                width: 45%;
            }
        }

        @media (max-width: 480px) {
            .book-item {
                width: 100%;
            }
        }

        footer {
            background-color: #222;
            color: white;
            text-align: center;
            padding: 10px 15px;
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
    <div class="genre-container">
        <h2>Mystery Books</h2>
        <div class="book-list">
            <!-- Book Item 1 -->
            <div class="book-item">
                <img src="book 6.jpeg" alt="You'd Be Home Now">
                <h4>you'd be home now</h4>
                <p>A journey of one sister, one brother, one family, to finally recognize and love each other for who they are, not who they are supposed to be.</p>
                <a href="read-book-1.php">Read</a>
            </div>

            <!-- Book Item 2 -->
            <div class="book-item">
                <img src="book 7.jpeg" alt="Violets Are Blue">
                <h4>violets are blue</h4>
                <p>About the beauty of romance and the power of human emotion.</p>
                <a href="read-book22.php">Read</a>
            </div>

            <!-- Book Item 3 -->
            <div class="book-item">
                <img src="book 8.jpeg" alt="The Ballad of Hate and Hope">
                <h4>The Ballad of Hate and Hope</h4>
                <p>A lyrical novella that tells the tale of a storyteller, Nensola, and an amateur pirate, Kit.</p>
                <a href="read-book-3.php">Read</a>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <footer>
        <p>&copy; 2025 Unwritten Tales. All rights reserved.</p>
        <div class="footer-links">
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="privacy.php">Privacy Policy</a>
        </div>
        <div class="social-icons">
            <a href="https://facebook.com">Facebook</a>
            <a href="https://twitter.com">Twitter</a>
            <a href="https://instagram.com">Instagram</a>
        </div>
    </footer>
    <script src="reading-mode.js"></script>
</body>
</html>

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
    <title>Non-Fiction - Unwritten Tales</title>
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
        <h2>Non-Fiction Books</h2>

        <div class="book-list">
            <!-- Book Item 1 -->
            <div class="book-item">
                <img src="book 9.jpeg" alt="Non-Fiction Book 1">
                <h4>Never Lie</h4>
                <p>wlywed couple, stranded in a remote mansion during a blizzard, uncover a missing psychiatrist's secret patient tapes, revealing a web of dark truths as they listen to the chilling recordings

                </p>
                <a href="read-book-1.php">Read</a>
            </div>

            <!-- Book Item 2 -->
            <div class="book-item">
                <img src="book 10.jpeg" alt="Non-Fiction Book 2">
                <h4>The Familiar</h4>
                <p>n a shabby house in the new capital of Madrid, a lowly kitchen scullion hides a gift for little miracles. But when her employer discovers Luzia Cotado's secret talent, she demands Luzia use her illusions to win over the royal court.
                    .</p>
                <a href="read-book-2.php">Read</a>
            </div>

            <!-- Book Item 3 -->
            <div class="book-item">
                <img src="book 11.jpeg" alt="Non-Fiction Book 3">
                <h4>Let's Split Up</h4>
                <p>A chilling YA thriller based around a horrifying double murder in a house supposedly haunted by the victim of another brutal slaying hundreds of years ago. A nail-biting and perfectly formed Thriller for the YA BookTok generation. This is Scooby Doo meets Win Lose Kill Die..</p>
                <a href="read-book33.php">Read</a>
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

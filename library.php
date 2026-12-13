<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Library - Unwritten Tales</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General Styling */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: #222;
            padding: 20px;
            color: white;
        } 

        header .logo img {
    width: 60px; /* Adjust size as needed */
    height: 60px; /* Ensures it's a perfect circle */
    border-radius: 50%; /* Makes it circular */
    object-fit: cover; /* Ensures the image fits well inside the circle */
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

        .search-container {
            display: inline-block;
            position: relative;
        }

        .search-input {
            padding: 10px;
            font-size: 14px;
            border: 2px solid #ddd;
            border-radius: 5px;
            width: 200px;
        }

        .search-btn {
            position: absolute;
            right: 0;
            top: 0;
            border: none;
            background: none;
            padding: 10px;
            cursor: pointer;
        }

        .search-icon {
            width: 20px;
            height: auto;
        }
        /* Section Styling */
        .library-section {
            padding: 50px 20px;
            background-color: #fff;
        }

        h2 {
            text-align: center;
            font-size: 28px;
            color: #333;
        }

        .library-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
            margin-top: 30px;
        }

        .library-category {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            background-color: #f9f9f9;
        }

        .library-category h3 {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
        }

        .no-books-message {
            text-align: center;
            color: #888;
            font-size: 18px;
            font-style: italic;
        }

        .book-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .book-item {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 30%;
            padding: 15px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .book-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .book-item img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .book-item h4 {
            font-size: 18px;
            margin: 10px 0;
            color: #333;
        }

        .book-item p {
            font-size: 14px;
            color: #777;
        }

        .book-item a {
            display: inline-block;
            background-color: #6C4F37;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
        }

        .book-item a:hover {
            background-color: #8B6F4D;
        }

        .back-to-home {
            display: block;
            text-align: center;
            background-color: #6C4F37;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 30px;
        }

        .back-to-home:hover {
            background-color: #8B6F4D;
        }

        footer {
            background-color: #222;
            color: white;
            padding: 20px;
            text-align: center;
        }

        
   

    </style>
</head>
<body>

    <!-- Header Section -->
  
    <?php include 'navbar.php'; ?>
       


    <!-- Library Section -->
    <section class="library-section">
        <h2>Your Library</h2>

        <div class="library-container">
            <!-- Currently Reading -->
            <div class="library-category">
                <h3>Currently Reading</h3>
                <div class="book-list">
                    <!-- Book Item: Replace with dynamic content -->
                    <div class="book-item">
                        <img src="book 1.jpg" alt="Book Cover 1">
                        <h4>The Maidens</h4>
                        <p>A 36-year-old widow investigates her niece's friend's murder...</p>
                        <a href="read-book-1.php">Continue Reading</a>
                    </div>
                    <div class="book-item">
                        <img src="book 2.jpg" alt="Book Cover 2">
                        <h4>The Power of Now</h4>
                        <p>A book about living in the present moment...</p>
                        <a href="read-book-2.php">Continue Reading</a>
                    </div>
                </div>
            </div>

            <!-- Wishlist -->
            <div class="library-category">
                <h3>Wishlist</h3>
                <div class="book-list">
                    <!-- Book Item: Replace with dynamic content -->
                    <div class="book-item">
                        <img src="book 3.jpg" alt="Book Cover 3">
                        <h4>How High We Go In The Dark</h4>
                        <p>A theme park designed for terminally ill children...</p>
                        <a href="wishlist-book-1.php">Add to Library</a>
                    </div>
                </div>
            </div>

            <!-- Archives -->
            <div class="library-category">
                <h3>Archives</h3>
                <div class="book-list">
                    <!-- Book Item: Replace with dynamic content -->
                    <div class="book-item">
                        <img src="book 4.jpg" alt="Book Cover 4">
                        <h4>The Seeker of Nothing</h4>
                        <p>A fable about owning your life...</p>
                        <a href="read-book-3.php">Read Again</a>
                    </div>
                </div>
            </div>

            <!-- Back to Home Button -->
            <a href="index.php" class="back-to-home">Back to Home</a>

        </div>
    </section>

    <!-- Footer Section -->
    <footer>
        <p>&copy; 2025 Unwritten Tales. All rights reserved.</p>
    </footer>
    <script src="reading-mode.js"></script>
</body>
</html>
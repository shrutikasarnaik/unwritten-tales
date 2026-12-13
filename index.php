<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unwritten Tales</title>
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

        /* Dropdown menu styles */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropbtn {
            color: white;
            text-decoration: none;
            font-size: 16px;
            text-transform: uppercase;
            font-weight: bold;
            padding: 10px;
            display: inline-block;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #6C4F37; /* Dropdown background */
            min-width: 160px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1;
            border-radius: 5px;
        }

        .dropdown-content a {
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            display: block;
            font-size: 14px;
        }

        .dropdown-content a:hover {
            background-color: #8B6F4D; /* Hover background */
            color: #fff;
        }

        .dropdown:hover .dropdown-content {
            display: block; /* Show dropdown on hover */
        }

        .dropdown:hover .dropbtn {
            background-color: #6C4F37; /* Change button background on hover */
            border-radius: 5px;
        }
/* Marquee Section */
.marquee-section {
    padding: 20px;
    background-color: white;
    overflow: hidden;
    white-space: nowrap;
    position: relative;
}

/* Marquee Container */
.marquee-container {
    display: flex;
    overflow: hidden;
    position: relative;
    width: 100%;
}

/* Marquee Content */
.marquee-content {
    display: flex;
    animation: scroll-marquee 15s linear infinite;
    width: 200%;
}
.marquee-content img {
    max-width: 150px;
    margin: 0 70px; /* Increased spacing */
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}


/* Keyframes for scrolling effect */
@keyframes scroll-marquee {
    from {
        transform: translateX(0%);
    }
    to {
        transform: translateX(-50%);
    }
}


        
    

        /* Recommended Books Section */
        .recommended-books-section {
            padding: 50px 20px;
            background-color: #fff;
        }

        .recommended-books-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
        }

        .book-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 30%;
            margin: 10px 0;
            padding: 15px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .book-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .book-cover {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .book-description {
            font-size: 14px;
            color: #555;
            margin-top: 10px;
        }

        .book-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 12px;
            color: #888;
        }

        /* Continue Reading Section */
        .continue-reading-section {
            padding: 50px 20px;
            background-color: #f9f9f9;
        }

        .continue-reading-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
        }

        /* Read Button Styling */
        .read-button {
            display: inline-block;
            background-color: #6C4F37; /* Customize button color */
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .read-button:hover {
            background-color: #8B6F4D; /* Hover color */
            transform: translateY(-3px);
        }

        /* Footer Section */
        footer {
            background-color: #222;
            color: white;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

   
    <!-- Scrolling Marquee Section -->
<section class="marquee-section">
    <div class="marquee-container">
        <div class="marquee-content">
            <img src="writer 1.jpeg" alt="author1">
            <img src="writer 2.jpeg" alt="suthor2">
            <img src="writer 3.jpeg" alt="author3">
            <img src="writer 4.jpeg" alt="author4">
            <img src="writer 5.jpeg" alt="author5"> <!-- Duplicate for smooth loop -->
            
        </div>
    </div>
</section>


    
    <!-- Recommended Books Section -->
    <section class="recommended-books-section">
        <h2>Recommended Books</h2>
        <div class="recommended-books-container">
            <div class="book-container">
                <img src="book 1.jpg" alt="Book Cover 1" class="book-cover">
                <h3>How High We Go In The Dark</h3>
                <p class="book-description">A theme park designed for terminally ill children...</p>
                <div class="book-stats">
                    <span>Reads: 1200</span>
                    <span>Likes: 300</span>
                    <span>Comments: 50</span>
                </div>
                <!-- Read Button -->
                <a href="read-book-1.php" class="read-button">Read</a>
            </div>
            <div class="book-container">
                <img src="book 2.jpg" alt="Book Cover 2" class="book-cover">
                <h3>Gothic Mystery Historical Thriller</h3>
                <p class="book-description">A style of writing that's mysterious, eerie, and suspenseful...</p>
                <div class="book-stats">
                    <span>Reads: 800</span>
                    <span>Likes: 150</span>
                    <span>Comments: 20</span>
                </div>
                <!-- Read Button -->
                <a href="read-book-2.php" class="read-button">Read<a>
            </div>
            <div class="book-container" style="margin-left: -200px;">
                <img src="book 3.jpg" alt="Book Cover 3" class="book-cover">
                <h3>The Seeker of Nothing</h3>
                <p class="book-description">A fable about owning your life...</p>
                <div class="book-stats">
                    <span>Reads: 500</span>
                    <span>Likes: 100</span>
                    <span>Comments: 10</span>
                </div>
                <!-- Read Button -->
                <a href="read-book-3.php" class="read-button">Read</a>
            </div>
        </div>
    </section>

    <!-- Continue Reading Section -->
    <section class="continue-reading-section">
    <h2>Continue Reading</h2>
    <div class="story-list">
        <?php
        include('config.php'); // Include database connection

        // Fetch books from database
        $query = "SELECT id, title, description, image, total_reads, likes, comments FROM stories ORDER BY created_at DESC";
        $result = mysqli_query($conn, $query);
        ?>

        <div class="recommended-books-section">
            <div class="recommended-books-container">
                <?php while ($book = mysqli_fetch_assoc($result)) : ?>
                    <div class="book-container">
                        <!-- Book Cover -->
                        <img src="images/<?php echo !empty($book['image']) ? $book['image'] : 'default-book.jpg'; ?>" alt="<?php echo htmlspecialchars($book['title']); ?>" class="book-cover">
                        
                        <!-- Book Title -->
                        <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                        
                        <!-- Book Description -->
                        <p class="book-description"><?php echo htmlspecialchars($book['description']); ?></p>
                        
                        <!-- Book Stats -->
                        <div class="book-stats">
                            <span>Reads: <?php echo isset($book['total_reads']) ? $book['total_reads'] : 0; ?></span>
                            <span>Likes: <?php echo isset($book['likes']) ? $book['likes'] : 0; ?></span>
                            <span>Comments: <?php echo isset($book['comments']) ? $book['comments'] : 0; ?></span>
                        </div>
                        
                        <!-- Read Button -->
                        <a href="view-story.php?id=<?php echo $book['id']; ?>" class="read-button">Read</a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>


    <!-- Footer Section -->
    <footer>
        <p>&copy; 2025 Unwritten Tales. All rights reserved.</p>
    </footer>
    <script src="reading-mode.js"></script>

</body>
</html>
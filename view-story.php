<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



include('config.php');  // Include database connection
 // Start the session to access user data

if (isset($_GET['id'])) {
    $story_id = $_GET['id'];

    // Fetch the story from the database based on the id
    $query = "SELECT * FROM stories WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $story_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $story = $result->fetch_assoc();
    } else {
        echo "<p>Story not found.</p>";
        exit;
    }

    // Handle comment submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment'])) {
        $user_name = $_POST['user_name'];
        $comment = $_POST['comment_text'];

        // Check if the user is logged in
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];  // Get user ID from session

            // Insert the comment into the database
            $insert_query = "INSERT INTO comments (story_id, user_id, user_name, comment) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("iiss", $story_id, $user_id, $user_name, $comment);  // Insert user_id as well
            $stmt->execute();

            // Redirect back to the same page to show the new comment
            header("Location: view-story.php?id=" . $story_id);
            exit;
        } else {
            echo "<p>You need to be logged in to post a comment.</p>";
        }
    }

    // Fetch all comments for this story
    $comments_query = "SELECT * FROM comments WHERE story_id = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($comments_query);
    $stmt->bind_param("i", $story_id);
    $stmt->execute();
    $comments_result = $stmt->get_result();

} else {
    echo "<p>Invalid story ID.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $story['title']; ?> - Unwritten Tales</title>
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
        .comments-section {
            margin-top: 30px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 10px;
        }
        .comment {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .comment p {
            margin: 5px 0;
        }
        .comment small {
            color: #888;
            font-size: 12px;
        }
        .comment-form {
            margin-top: 30px;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .comment-form label {
            display: block;
            margin-bottom: 5px;
        }
        .comment-form input, .comment-form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .comment-form button {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .comment-form button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

    
    <h1><Center><?php echo htmlspecialchars($story['title']); ?></Center></h1>
    


<div class="container">
    <!-- Story Content -->
    <div class="story-content">
        <h2>Chapter 1: <?php echo htmlspecialchars($story['title']); ?></h2>
        <p><?php echo nl2br(htmlspecialchars($story['story'])); ?></p>
    </div>

    <!-- Comments Section -->
    <div class="comments-section">
        <h3>Comments</h3>
        <?php if ($comments_result->num_rows > 0): ?>
            <?php while ($comment = $comments_result->fetch_assoc()): ?>
                <div class="comment">
                    <p><strong><?php echo htmlspecialchars($comment['user_name']); ?>:</strong></p>
                    <p><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                    <small><?php echo date('F j, Y, g:i a', strtotime($comment['created_at'])); ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No comments yet. Be the first to comment!</p>
        <?php endif; ?>
    </div>

    <!-- Add Comment Form -->
    <div class="comment-form">
        <h3>Add a Comment</h3>
        <form method="POST">
            <label for="user_name">Your Name</label>
            <input type="text" name="user_name" id="user_name" required>

            <label for="comment_text">Your Comment</label>
            <textarea name="comment_text" id="comment_text" required></textarea>

            <button type="submit" name="comment">Submit Comment</button>
        </form>
    </div>

    <div class="back-to-home">
        <button class="nav-btn" onclick="window.location.href='index.php'">Back to Home</button>
    </div>
</div>
<script src="reading-mode.js"></script>
</body>
</html>

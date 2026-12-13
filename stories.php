<?php
session_start();
include('config.php');

$query = "SELECT stories.id, stories.title, users.username, stories.created_at FROM stories JOIN users ON stories.user_id = users.id ORDER BY stories.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stories</title>
    <link rel="stylesheet" href="styles.css">
    <style>.stories-container {
    padding: 30px;
    max-width: 1000px;
    margin: 0 auto;
}

.stories-container h1 {
    text-align: center;
    margin-bottom: 40px;
}

.story {
    background-color: #fff;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.story h2 {
    font-size: 24px;
    color: #333;
}

.story p {
    font-size: 16px;
    color: #555;
}

.story .view-story {
    background-color: #3498db;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 8px;
}

.story .view-story:hover {
    background-color: #2980b9;
}
</style>
</head>
<body>
    <div class="stories-container">
        <h1>All Stories</h1>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="story">
                    <h2><?php echo $row['title']; ?></h2>
                    <p><strong>By:</strong> <?php echo $row['username']; ?> | <strong>Published:</strong> <?php echo $row['created_at']; ?></p>
                    <a href="view-story.php?id=<?php echo $row['id']; ?>" class="view-story">Read Story</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No stories available yet. Be the first to share!</p>
        <?php endif; ?>
    </div>
    <script src="reading-mode.js"></script>
</body>
</html>

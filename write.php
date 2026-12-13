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
    <title>Write - Unwritten Tales</title>
    <link rel="stylesheet" href="write.css">
    <script defer src="scripts.js"></script>
</head>
<body>
<?php include 'navbar.php'; ?>

    <div class="form-container">
        <!-- Left Section for Book Cover Upload -->
        <!-- <div class="form-left">
            <div class="cover-upload">
                <h3>Upload Book Cover</h3>
                <input type="file" id="coverImage" name="coverImage" accept="image/*" required>
                <div id="coverPreview"></div>
            </div>
        </div> -->

        <!-- Right Section for Book Information -->
        <div class="form-right">
            <h2>Book Information</h2>
            <form id="bookForm" action="/submit" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Book Title:</label>
                    <input type="text" id="title" name="title" placeholder="Enter the book title" required>
                </div>

                <div class="form-group">
                    <label for="tags">Tags:</label>
                    <input type="text" id="tags" name="tags" placeholder="e.g. Fantasy, Romance, Sci-Fi" required>
                </div>

                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" placeholder="Enter book description" rows="5" required></textarea>
                </div>

               

                <div class="form-group full-width">
                    <a href="add-story.php" class="btn" id="proceedWritingBtn">Proceed to Writing</a>
                </div>
            </form>
        </div>
    </div>
    <script src="reading-mode.js"></script>
</body>
</html>

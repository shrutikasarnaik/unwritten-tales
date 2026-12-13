<?php
// Include the database configuration
include('config.php');

// Check if the form is submitted
if (isset($_POST['submit_comment'])) {
    $story_id = $_POST['story_id'];
    $comment_text = $_POST['comment_text'];
    $username = $_POST['username'];

    // Insert the comment into the database
    $stmt = $conn->prepare("INSERT INTO comments (story_id, comment_text, username, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iss", $story_id, $comment_text, $username);

    if ($stmt->execute()) {
        // Redirect back to the story page after comment submission
        header("Location: view-story.php?id=" . $story_id);
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

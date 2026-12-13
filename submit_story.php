<?php
include('config.php'); // Include the database connection

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    // Handling image upload (if provided)
    if (isset($_FILES['story_image']) && $_FILES['story_image']['error'] == 0) {
        // Get image details
        $image_tmp = $_FILES['story_image']['tmp_name'];
        $image_name = $_FILES['story_image']['name'];
        $image_size = $_FILES['story_image']['size'];
        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);

        // Check if the file is an image (optional)
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($image_ext), $allowed_extensions)) {
            // Generate a unique filename and move the uploaded image
            $new_image_name = uniqid() . '.' . $image_ext;
            $image_path = 'uploads/stories/' . $new_image_name;
            move_uploaded_file($image_tmp, $image_path);
        } else {
            // Handle invalid file type
            echo "Please upload a valid image (JPG, JPEG, PNG, GIF).";
            exit;
        }
    } else {
        // If no image is uploaded, set image_path to NULL
        $image_path = NULL;
    }

    // Insert story data into the database (including the image path)
    $stmt = $conn->prepare("INSERT INTO stories (title, content, image_path) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $content, $image_path);

    if ($stmt->execute()) {
        echo "Story uploaded successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<?php
include('config.php'); // Database connection

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$notification = ''; // Success/Error Message

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Error: User not logged in.");
}

if (isset($_POST['submit'])) {
    if (!empty($_POST['title']) && !empty($_POST['story'])) {
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $story = mysqli_real_escape_string($conn, $_POST['story']);
        $user_id = $_SESSION['user_id']; // User ID from session

        $newImageName = null; // Default

        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $imageName = $_FILES['image']['name'];
            $imageTmp = $_FILES['image']['tmp_name'];
            $imageSize = $_FILES['image']['size'];
            $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
            $newImageName = uniqid('book_', true) . '.' . $imageExt;
            $uploadDir = 'images/';

            // Validate file type and size
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($imageExt, $allowedExts)) {
                $notification = 'Invalid image format. Only JPG, JPEG, PNG, and GIF allowed.';
            } elseif ($imageSize > 5 * 1024 * 1024) { // Limit: 5MB
                $notification = 'Image size too large. Max 5MB allowed.';
            } else {
                // Move uploaded file
                if (!move_uploaded_file($imageTmp, $uploadDir . $newImageName)) {
                    $notification = 'Error uploading the image.';
                    $newImageName = null; // Reset image
                }
            }
        }

        // Insert into database
        $imageSQL = $newImageName ? "'$newImageName'" : "NULL";
        $query = "INSERT INTO stories (title, story, image, user_id) 
                  VALUES ('$title', '$story', $imageSQL, '$user_id')";
        if (mysqli_query($conn, $query)) {
            $notification = 'Story added successfully!';
        } else {
            $notification = 'Database Error: ' . mysqli_error($conn);
        }
    } else {
        $notification = 'Please fill in all fields.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Story</title>
    <link rel="stylesheet" href="styles.css">

    <script>
        async function checkGrammar() {
            let text = document.getElementById("story").value.trim();
            if (text === "") {
                alert("Please enter a story first.");
                return;
            }

            try {
                let response = await fetch("https://api.languagetool.org/v2/check", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: new URLSearchParams({ text: text, language: "en-US" })
                });

                let data = await response.json();
                if (data.matches.length > 0) {
                    let suggestions = data.matches.map(match => 
                        `Mistake: ${match.context.text}\nSuggestion: ${match.replacements.map(rep => rep.value).join(", ")}`  
                    ).join("\n\n");
                    alert(suggestions);
                } else {
                    alert("No grammar issues found.");
                }
            } catch (error) {
                alert("Error checking grammar.");
            }
        }

        async function generateTitle() {
    try {
        let response = await fetch("generate-ai.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ action: "title" })
        });

        let data = await response.json();
        if (data.result) {
            document.getElementById("title").value = data.result;
        } else {
            alert("Error generating title. Try again.");
        }
    } catch (error) {
        alert("Error connecting to AI service.");
    }
}

async function generateSynopsis() {
    let storyText = document.getElementById("story").value;
    if (storyText.trim() === "") {
        alert("Please enter a story first.");
        return;
    }

    try {
        let response = await fetch("generate-ai.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ action: "synopsis", story: storyText })
        });

        let data = await response.json();
        if (data.result) {
            alert("Generated Synopsis: " + data.result);
        } else {
            alert("Error generating synopsis. Try again.");
        }
    } catch (error) {
        alert("Error connecting to AI service.");
    }
}

    </script>

    <style>
        .container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
        }
        h2 { text-align: center; }
        label { display: block; margin-bottom: 5px; }
        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        textarea { min-height: 200px; resize: vertical; }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        button:hover { background-color: #2980b9; }
        .notification {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 18px;
            display: none;
        }
        .notification.error { background-color: #dc3545; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<?php if ($notification): ?>
    <div class="notification <?php echo (strpos($notification, 'Error') !== false) ? 'error' : ''; ?>" id="notification-box">
        <?php echo $notification; ?>
    </div>
<?php endif; ?>

<div class="container">
    <form action="add-story.php" method="POST" enctype="multipart/form-data">
        <h2>Add Your Story</h2>

        <!-- Title -->
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required>
        <button type="button" onclick="generateTitle()">Generate Title</button>

        <!-- Story -->
        <label for="story">Story:</label>
        <textarea id="story" name="story" required></textarea>
        <button type="button" onclick="checkGrammar()">Check Grammar</button>
        <button type="button" onclick="generateSynopsis()">Generate Synopsis</button>

        <!-- Image Upload -->
        <label for="image">Upload Image:</label>
        <input type="file" id="image" name="image" accept="image/*">

        <button type="submit" name="submit">Add Story</button>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var notificationBox = document.getElementById('notification-box');
        if (notificationBox) {
            notificationBox.style.display = 'block';
            setTimeout(() => { notificationBox.style.display = 'none'; }, 5000);
        }
    });
</script>

</body>
</html>

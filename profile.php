<?php
session_start();
include('config.php');

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data from the database
$query = "SELECT username, full_name, bio, twitter, instagram, profile_pic FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission to update user details
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $twitter = mysqli_real_escape_string($conn, $_POST['twitter']);
    $instagram = mysqli_real_escape_string($conn, $_POST['instagram']);
    
    // Profile Picture Handling
    if (!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "images/";
        $profile_pic = basename($_FILES['profile_pic']['name']);
        $target_file = $target_dir . $profile_pic;
        
        // Move the uploaded file
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
            $update_query = "UPDATE users SET full_name=?, bio=?, twitter=?, instagram=?, profile_pic=? WHERE id=?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("sssssi", $full_name, $bio, $twitter, $instagram, $profile_pic, $user_id);
        } else {
            $_SESSION['error'] = "Failed to upload profile picture.";
            header('Location: profile.php');
            exit();
        }
    } else {
        $update_query = "UPDATE users SET full_name=?, bio=?, twitter=?, instagram=? WHERE id=?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ssssi", $full_name, $bio, $twitter, $instagram, $user_id);
    }

    if ($stmt->execute()) {
        $_SESSION['message'] = "Profile updated successfully!";
        header('Location: profile.php');
        exit();
    } else {
        $_SESSION['error'] = "Failed to update profile!";
    }
}

// Fetch user's stories
$story_query = "SELECT id, title, image FROM stories WHERE user_id = ?";
$stmt = $conn->prepare($story_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stories_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="profile.css">
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }

        /* Navigation Bar */
        header {
            background-color: #333;
            padding: 15px 0;
        }

        nav ul {
            list-style-type: none;
            display: flex;
            justify-content: center;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav a {
            text-decoration: none;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #f4a261;
        }

        nav a.active {
            color: #f4a261;
        }

        /* Profile Section */
        .profile-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 40px;
            padding: 0 20px;
        }

        .profile-info {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
        }

        .left-section {
            margin-right: 20px;
            text-align: center;
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #f4a261;
        }

        .username {
            font-weight: bold;
            font-size: 20px;
            color: #333;
        }

        .right-section {
            flex-grow: 1;
        }

        .name {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .bio {
            font-size: 16px;
            margin-bottom: 20px;
            color: #777;
        }

        .social-links a {
            padding: 10px;
            margin-right: 15px;
            text-decoration: none;
            color: white;
            background-color: #2a9d8f;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .social-links a:hover {
            background-color: #264653;
        }

        /* Edit Profile Form */
        .edit-profile-form {
            margin-top: 20px;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        .edit-profile-form h2 {
            font-size: 22px;
            margin-bottom: 15px;
            text-align: center;
        }

        .edit-profile-form label {
            display: block;
            font-weight: bold;
            margin-top: 10px;
            font-size: 14px;
        }

        .edit-profile-form input,
        .edit-profile-form textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .edit-profile-form textarea {
            resize: vertical;
            height: 80px;
        }

        .edit-profile-form button {
            margin-top: 15px;
            padding: 10px 15px;
            border: none;
            background: #007bff;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }

        .edit-profile-form button:hover {
            background: #0056b3;
        }

        /* User Stories Section */
        .user-stories {
            width: 100%;
            max-width: 900px;
            margin-top: 30px;
        }

        .user-stories h2 {
            font-size: 22px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Story Grid */
        .story-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .story-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
            text-align: center;
        }

        .story-card:hover {
            transform: translateY(-5px);
        }

        .story-card a {
            text-decoration: none;
            color: black;
        }

        .story-card h3 {
            font-size: 18px;
            margin: 10px 0;
        }

        .story-card p {
            font-size: 14px;
            color: #777;
        }

        .view-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background: #007bff;
            color: white;
            font-size: 14px;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }

        .view-btn:hover {
            background: #0056b3;
        }

        /* Story Image */
        .story-image {
            width: 100%;
            height: auto;
            border-radius: 10px;
            margin-top: 10px;
            object-fit: cover;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-info {
                flex-direction: column;
                align-items: center;
            }

            .left-section {
                margin-right: 0;
                margin-bottom: 20px;
            }

            .profile-pic {
                width: 100px;
                height: 100px;
            }

            .story-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
    <div class="profile-container">
        <h1>Profile</h1>

        <!-- Display messages -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php elseif (isset($_SESSION['error'])): ?>
            <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="profile-info">
            <div class="left-section">
                <img src="images/<?php echo !empty($user['profile_pic']) ? htmlspecialchars($user['profile_pic']) : 'default_profile.jpg'; ?>" alt="Profile Picture" class="profile-pic">
                <h5 class="username"><?php echo htmlspecialchars($user['username']); ?></h5>
            </div>
            <div class="right-section">
                <h1 class="name"><?php echo !empty($user['full_name']) ? htmlspecialchars($user['full_name']) : 'No name set'; ?></h1>
                <p class="bio"><?php echo !empty($user['bio']) ? htmlspecialchars($user['bio']) : 'No bio set'; ?></p>
                <div class="social-links">
                    <?php if (!empty($user['twitter'])): ?>
                        <a href="https://twitter.com/<?php echo htmlspecialchars($user['twitter']); ?>" target="_blank" class="social-btn twitter">Twitter</a>
                    <?php endif; ?>
                    <?php if (!empty($user['instagram'])): ?>
                        <a href="https://instagram.com/<?php echo htmlspecialchars($user['instagram']); ?>" target="_blank" class="social-btn instagram">Instagram</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Display user's stories -->
        <div class="user-stories">
            <h2>Your Stories</h2>
            <?php if ($stories_result->num_rows > 0): ?>
                <div class="story-grid">
                    <?php while ($story = $stories_result->fetch_assoc()): ?>
                        <div class="story-card">
                            <a href="view-story.php?id=<?php echo $story['id']; ?>">
                                <h3><?php echo htmlspecialchars($story['title']); ?></h3>
                            </a>
                            <?php if (!empty($story['image'])): ?>
                                <img src="images/<?php echo htmlspecialchars($story['image']); ?>" alt="Story Image" class="story-image">
                            <?php else: ?>
                                <img src="images/default_story_image.jpg" alt="Default Story Image" class="story-image">
                            <?php endif; ?>
                            <a href="view-story.php?id=<?php echo $story['id']; ?>" class="view-btn">View Story</a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>You haven't uploaded any stories yet.</p>
            <?php endif; ?>
        </div>

        <!-- Profile Edit Form -->
        <div class="edit-profile-form">
            <h2>Edit Your Profile</h2>
            <form action="profile.php" method="post" enctype="multipart/form-data">
                <label for="full_name">Full Name</label>
                <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>">

                <label for="bio">Bio</label>
                <textarea name="bio" id="bio"><?php echo htmlspecialchars($user['bio']); ?></textarea>

                <label for="twitter">Twitter Username</label>
                <input type="text" name="twitter" id="twitter" value="<?php echo htmlspecialchars($user['twitter']); ?>">

                <label for="instagram">Instagram Username</label>
                <input type="text" name="instagram" id="instagram" value="<?php echo htmlspecialchars($user['instagram']); ?>">

                <label for="profile_pic">Profile Picture</label>
                <input type="file" name="profile_pic" id="profile_pic">

                <button type="submit">Update Profile</button>
            </form>
        </div>
    </div>
    <script src="reading-mode.js"></script>
</body>
</html>

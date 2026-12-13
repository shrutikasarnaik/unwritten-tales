=<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write Your Story - Unwritten Tales</title>
    <link rel="stylesheet" href="write-your-story.css">
    <script defer src="scripts.js"></script>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="write.php" class="nav-link">Write</a></li>
                <li><a href="profile.php" class="nav-link">Profile</a></li>
                <li><a href="login.php" class="nav-link">Login</a></li>
            </ul>
        </nav>
    </header>

    <div class="content-container">
        <h1>Write Your Story</h1>
        <h2>Let your creativity flow</h2>

        <div class="textarea-container">
            <textarea id="storyText" placeholder="Start writing your story here..."></textarea>
        </div>

        <!-- Font Controls -->
        <div class="font-controls">
            <label for="fontStyle">Font Style:</label>
            <select id="fontStyle" onchange="changeFontStyle()">
                <option value="Arial">Arial</option>
                <option value="Georgia">Georgia</option>
                <option value="Courier New">Courier New</option>
            </select>
        </div>

        <div class="controls-container">
            <select id="fontSize" onchange="changeFontSize()">
                <option value="16px">16px</option>
                <option value="18px">18px</option>
                <option value="20px">20px</option>
            </select>

            <input type="color" id="bgColor" onchange="changeBackgroundColor()" value="#ffffff">
        </div>

        <div class="save-btn-container">
            <button class="btn" onclick="saveStory()">Save Story</button>
        </div>
    </div>
    <script src="reading-mode.js"></script>
</body>
</html>

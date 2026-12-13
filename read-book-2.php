<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gothic Mystery Historical Thriller</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #222;
            padding: 20px;
            text-align: center;
            color: white;
        }
        .story-content {
            display: none;
            padding: 20px;
            max-width: 800px;
            margin: 20px auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .story-content.active {
            display: block;
        }
        .nav-btn {
            display: inline-block;
            margin: 10px 5px;
            background-color: #6C4F37;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }
        .nav-btn:hover {
            background-color: #8B6F4D;
        }
    </style>
</head>
<body>
    <header>
        <h1>Gothic Mystery Historical Thriller</h1>
    </header>

    <!-- Chapter 1 -->
    <div class="story-content active" id="chapter1">
        <h2>Chapter 1: A Letter from the Past</h2>
        <p>
            Margaret "Maggie" Lockwood was a historian with a penchant for uncovering forgotten truths. Her modest London apartment was crammed with dusty books, aged maps, and photographs of ruins she had explored. But nothing intrigued her more than the letter she had received that morning.  

The letter, yellowed with time and written in spidery script, read:  
*"To whom it may concern, the Blackthorn Chapel hides a secret that should remain buried. Do not seek it unless you are prepared to face the darkness that lies within."*  

Enclosed was a map, faded but legible, leading directly to the chapel. Maggie felt a thrill she couldn’t explain. She packed her journal, flashlight, and an old revolver—just in case—and set off for Blackthorn Forest.  

        </p>
        <button class="nav-btn" onclick="goHome()">Back to Home</button>
        <button class="nav-btn" onclick="showChapter('chapter2')">Next Chapter</button>
    </div>

    <!-- Chapter 2 -->
    <div class="story-content" id="chapter2">
        <h2>Chapter 2: The Arrival</h2>
        <p>
            The forest loomed large, its gnarled trees twisting into the sky. Maggie parked her car on a gravel road and ventured in, map in hand. The sound of her boots crunching against leaves was swallowed by the oppressive silence of the woods.  

Hours later, she stood before the chapel. Its door was ajar, creaking with the wind. Maggie hesitated, her instincts warning her to turn back. But curiosity drove her forward.  

Inside, the air was thick with the smell of mildew and decay. A strange coldness seeped into her bones. She shone her flashlight over the pews, now splintered and covered in moss. At the altar, she found an inscription:  
*"Here lies the truth of the Thorne legacy. May it never rise again."*  

As her fingers traced the inscription, a sudden gust of wind extinguished her flashlight.  



            
        </p>
        
        <button class="nav-btn" onclick="showChapter('chapter1')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('chapter3')">Next Chapter</button>
    </div>

    <!-- Chapter 3 -->
    <div class="story-content" id="chapter3">
        <h2>Chapter 3: The Journal of Lady Elysia</h2>
        <p>
            Maggie relit her flashlight with trembling hands. She noticed a hidden compartment beneath the altar. Inside was a leather-bound journal, its pages brittle with age. It belonged to Lady Elysia Thorne.  

The journal told of her isolation as the daughter of the wealthy Thorne family, the chapel’s benefactors. Her entries grew darker with each passing year, detailing her forbidden love with a scholar named Julian and the experiments they conducted to “bridge the veil between life and death.”  

One entry made Maggie’s blood run cold:  
*"We have succeeded in summoning a presence, but it is not what we hoped. It is something older, hungrier. Julian has been taken. It demands more. I fear for my soul."*  

            </p>
        
        <button class="nav-btn" onclick="showChapter('chapter2')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('chapter4')">Next Chapter</button>
    </div>

    <!-- Chapter 4 -->
    <div class="story-content" id="chapter4">
        <h2>Chapter 4: The Watcher in the Shadows</h2>
        <p>
            Maggie’s investigation was interrupted by a sound—a faint rustling. Her flashlight revealed nothing, but she felt eyes on her. She turned sharply, and for a split second, she thought she saw a figure dart between the pews.  

Convinced she was being followed, Maggie decided to leave. As she reached the doorway, the chapel’s bell tolled. It was impossible; the bell tower had collapsed decades ago.  

A deep, guttural voice whispered, *“You should not have come.”*  

        </p>
        
        <button class="nav-btn" onclick="showChapter('chapter3')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('epilogue')">Next Chapter</button>
    </div>


    <!-- Epilogue -->
    <div class="story-content" id="epilogue">
        <h2>Epilogue</h2>
        <p>
            The chapel stood silent once more. Maggie left the forest, forever changed. She dedicated her life to uncovering and protecting the forgotten stories of history, ensuring that the darkness of the past could never threaten the future again.  

But sometimes, in the quiet hours of the night, Maggie would hear the faint tolling of a bell and feel a chill run down her spine, as if the chapel’s shadow still lingered in the corners of her mind.
            
        </p>
        
        <button class="nav-btn" onclick="showChapter('chapter4')">Previous Chapter</button>
    </div>

    <script>
        function goHome() {
    window.location.href = 'index.php'; // Replace 'index.html' with the path to your homepage file.
}

        function showChapter(chapterId) {
            const chapters = document.querySelectorAll('.story-content');
            chapters.forEach(chapter => chapter.classList.remove('active'));
            document.getElementById(chapterId).classList.add('active');
        }
    </script>
    <script src="reading-mode.js"></script>
</body>
</html>

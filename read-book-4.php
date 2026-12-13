<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Maidens</title>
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
        <h1>The Maidens</h1>
    </header>

    <!-- Chapter 1 -->
    <div class="story-content active" id="chapter1">
        <h2>Chapter 1: The Invitation</h2>
        <p>
            Marina Caldwell, a 36-year-old widow, had spent the last five years retreating into a quiet, predictable life in a small seaside town. The unexpected death of her husband had left her hollow, seeking solace in solitude and books. But one summer evening, she received an urgent call from her niece, Zoe.

“A friend of mine, Lila, has been murdered,” Zoe said, her voice trembling. “It happened on campus. I… I need you, Aunt Marina.”

Zoe was studying at the prestigious St. Artemis University, nestled in the heart of Cambridge. Though Marina hadn’t been to the university since her own student days, she couldn’t ignore the desperation in Zoe’s voice.

Two days later, Marina arrived at the ivy-covered campus. The news of Lila’s murder was everywhere. Whispers of a mysterious group called “The Maidens” circulated among the students. They were an exclusive society of young women led by a charismatic and enigmatic professor, Dr. Julian Merrick, known for his lectures on Greek tragedy.

Marina felt unease as she began to uncover fragments of Lila’s life. Her niece hinted that Lila had been drawn to The Maidens before her death.
        </p>
        <button class="nav-btn" onclick="goHome()">Back to Home</button>
        <button class="nav-btn" onclick="showChapter('chapter2')">Next Chapter</button>
    </div>

    <!-- Chapter 2 -->
    <div class="story-content" id="chapter2">
        <h2>Chapter 2: Shadows in the Spotlight</h2>
        <p>Determined to uncover the truth, Marina attended one of Dr. Merrick’s lectures. He was magnetic, with piercing eyes that seemed to see through her. He spoke of ancient rituals, tragic love, and the concept of sacrifice. The students were captivated, and Marina couldn’t deny his allure.

            Later, she cornered one of Lila’s friends, a shy girl named Emma. “Lila wanted to leave The Maidens,” Emma whispered. “She told me she was scared… but she wouldn’t say why.”
            
            Marina’s suspicions deepened. She discovered that The Maidens held secret gatherings in the old chapel at night. Driven by a mix of fear and determination, Marina decided to investigate.
            
            That night, she watched from the shadows as The Maidens gathered. Dressed in flowing white robes, they recited passages from Greek texts. Dr. Merrick stood at the center, his voice commanding. Marina noticed Zoe among them and felt a chill run down her spine.
            
            
            



            
        </p>
        
        <button class="nav-btn" onclick="showChapter('chapter1')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('chapter3')">Next Chapter</button>
    </div>

    <!-- Chapter 3 -->
    <div class="story-content" id="chapter3">
        <h2>Chapter 3: The Web Tightens</h2>
        <p>Zoe was evasive when Marina confronted her. “I joined because Lila asked me to,” she admitted. “But I don’t think Julian—or Dr. Merrick—had anything to do with her death. He’s… brilliant. Misunderstood.”

            Marina’s frustration grew as Zoe seemed entranced by the professor. To make matters worse, the police were closing the case, labeling Lila’s murder as a random attack.
            
            But Marina couldn’t shake the feeling that the danger was closer than anyone realized. She started connecting the dots—Lila’s growing unease, The Maidens’ secrecy, and Dr. Merrick’s obsession with sacrifice.
            
            A chilling thought struck her: what if Lila’s death wasn’t random? What if it was part of a ritual?
            
            
            
            </p>
        
        <button class="nav-btn" onclick="showChapter('chapter2')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('chapter4')">Next Chapter</button>
    </div>

    <!-- Chapter 4 -->
    <div class="story-content" id="chapter4">
        <h2>Chapter 4: A Deadly Revelation</h2>
        <p>Determined to expose the truth, Marina snuck into Dr. Merrick’s office late at night. Among his papers, she found disturbing evidence—a collection of photos of The Maidens, detailed notes about each girl, and references to ancient sacrificial rituals.

            As she pieced together the evidence, she heard footsteps. Turning, she came face to face with Dr. Merrick.
            
            “You shouldn’t be here, Marina,” he said, his voice calm but menacing.
            
            “Why, Julian?” Marina demanded. “Why did Lila have to die?”
            
            “She was unworthy,” Dr. Merrick said, his mask of charm slipping to reveal cold indifference. “The Maidens are not a game. They are a legacy, a living connection to the ancients. Lila betrayed us, and she paid the price.”
            
            Before Marina could react, Zoe appeared in the doorway. Her eyes widened in horror as she took in the scene.
            
        </p>
        
        <button class="nav-btn" onclick="showChapter('chapter3')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('epilogue')">Next Chapter</button>
    </div>


    <!-- Epilogue -->
    <div class="story-content" id="epilogue">
        <h2>Epilogue</h2>
        <p>Dr. Merrick was arrested that night after Marina and Zoe escaped and alerted the authorities. The evidence Marina uncovered was enough to tie him to Lila’s murder and the dark secrets of The Maidens.

            Zoe, shaken but grateful, left St. Artemis University and moved in with Marina. Together, they began to rebuild their lives, finding solace in each other’s company.
            
            Marina, once consumed by grief, found a renewed sense of purpose. She had faced the darkness and emerged stronger, vowing never to retreat from life again.
            
            As for The Maidens, the group was disbanded, their secrets buried with Dr. Merrick’s conviction. But the echoes of their rituals lingered, a reminder that even the most prestigious places could harbor darkness.
            
            And Marina, the reluctant detective, found herself pondering life’s twists and turns, ready for whatever mysteries the future might hold.
            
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

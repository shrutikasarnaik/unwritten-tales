<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Seeker of nothing</title>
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
        <h1>The Seeker of Nothing</h1>
    </header>

    <!-- Chapter 1 -->
    <div class="story-content active" id="chapter1">
        <h2>Chapter 1</h2>
        <p>
            Arin, a quiet and enigmatic figure, lived in the small village of Solvan. Solvan was a place of bustling markets, ceaseless ambition, and endless comparisons. The villagers measured success by wealth, status, and possessions. But Arin was different.

He wandered the countryside, marveling at the simplest things—a wildflower blooming by the roadside, the melody of a bird's call, or the play of light on the river's surface. He seemed to need nothing and wanted for nothing.

“Why don’t you settle down?” the blacksmith asked him one day.
“Because I am not unsettled,” Arin replied with a smile, leaving the blacksmith scratching his head.

Arin’s lack of attachment confused many, but his serene presence drew just as many curious admirers.
        </p>
        <button class="nav-btn" onclick="goHome()">Back to Home</button>
        <button class="nav-btn" onclick="showChapter('chapter2')">Next Chapter</button>
    </div>

    <!-- Chapter 2 -->
    <div class="story-content" id="chapter2">
        <h2>Chapter 2</h2>
        <p>
            One crisp autumn morning, a wealthy merchant named Edric visited the village. Edric was infamous for his greed and ambition, always seeking more—more gold, more power, and more influence.

Hearing whispers of Arin, the merchant’s curiosity was piqued. “A man who seeks nothing? Impossible!” he declared.

Edric approached Arin as he sat beneath an ancient oak tree, gazing at the golden leaves swirling in the breeze.

“Arin,” Edric said, his voice thick with skepticism, “I have heard of your strange ways. If you truly seek nothing, then I challenge you.”

Arin tilted his head, his eyes calm and curious. “What is your challenge?”

“I will give you a chest of gold,” Edric said, “if you can show me the greatest treasure in the world. But if you fail, you must become my servant.”

Arin considered the offer for a moment. “I accept your challenge,” he said.

            
        </p>
        
        <button class="nav-btn" onclick="showChapter('chapter1')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('chapter3')">Next Chapter</button>
    </div>

    <!-- Chapter 3 -->
    <div class="story-content" id="chapter3">
        <h2>Chapter 3</h2>
        <p>
            The next morning, the two set off on their journey. Edric carried a small bag of provisions and his ever-present ledger, while Arin carried nothing but a walking stick.

Their first stop was a grand palace, where a king ruled over a vast kingdom. The king proudly displayed his treasures—jewels the size of a man’s fist, golden statues, and silken tapestries.

“This must be the greatest treasure,” Edric said, his eyes gleaming.

Arin shook his head. “These are objects, not treasures,” he said simply.

The king frowned, and the two travelers moved on.


            </p>
        
        <button class="nav-btn" onclick="showChapter('chapter2')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('chapter4')">Next Chapter</button>
    </div>

    <!-- Chapter 4 -->
    <div class="story-content" id="chapter4">
        <h2>Chapter 4</h2>
        <p>
            In a remote village, they met an elderly woman who was beloved by all. She shared her wisdom with the villagers, helped the sick, and cared for orphaned children.

“This must be the greatest treasure,” Edric said, watching the woman’s compassion.

Arin smiled but shook his head. “Her kindness is beautiful, but it is hers to own. It cannot be my treasure.”

Edric grew frustrated, but they continued their journey. 

        </p>
        
        <button class="nav-btn" onclick="showChapter('chapter3')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('epilogue')">Next Chapter</button>
    </div>


    <!-- Epilogue -->
    <div class="story-content" id="epilogue">
        <h2>Epilogue</h2>
        <p>
            Weeks passed, and Edric grew weary. His ledger was filled with notes, yet none seemed to meet Arin’s definition of the greatest treasure. One night, as they camped by a lake, Arin invited Edric to sit by the water.

“Look at your reflection,” Arin said.

Edric leaned over, seeing his face mirrored in the still water. “What of it?” he asked impatiently.

“Do you see yourself clearly?” Arin asked.

Edric frowned. “I see a man who has worked hard, amassed wealth, and sought greatness.”

“And are you content with what you see?” Arin’s question hung in the air like a distant echo.

For the first time, Edric faltered. He realized that despite his wealth and achievements, he felt empty. He had spent his life chasing more, yet he had never stopped to ask what truly mattered.
The next morning, Edric spoke softly, his voice devoid of its usual arrogance. “I think I understand now. The greatest treasure is not gold or power. It is owning one’s life, living with purpose and contentment.”

Arin smiled. “The greatest treasure is within each of us. It is the ability to live authentically, free from the weight of others’ expectations.”

Edric looked at Arin with newfound respect. “You’ve kept your part of the bargain. You’ve shown me the greatest treasure.”
When they returned to Solvan, Edric surprised the villagers by renouncing his relentless pursuit of wealth. He began living simply, helping others and finding joy in the little things.

Arin, true to his nature, continued his quiet wanderings. But now, he was no longer alone in his understanding.

The villagers began to speak of Edric not as the greedy merchant he once was, but as a man who had found something priceless.

And so, the fable of "The Seeker of Nothing" became a story told for generations, reminding all who heard it that the greatest treasure lies not in what we own, but in how we live.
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

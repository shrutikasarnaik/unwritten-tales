<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Power of Now</title>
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
        <h1>The Power of Now</h1>
    </header>

    <!-- Chapter 1 -->
    <div class="story-content active" id="chapter1">
        <h2>Chapter 1: The Reluctant Helper</h2>
        <p>
            Asha was the person everyone turned to for help. Need a last-minute babysitter? Call Asha. Need someone to cover a shift? Asha will do it. Whether it was family, friends, or coworkers, Asha always said “yes.”

But the constant demands had left her exhausted. Her dreams of opening her own art studio were pushed aside for errands and favors. She worked late into the night, only to wake up and repeat the cycle of giving.

One day, her best friend Priya asked her to plan a surprise party. “It’s just a small thing,” Priya said. “You’re so good at organizing, and I’m swamped.”

Asha hesitated but nodded. “Of course,” she replied, despite the mountain of tasks already on her plate.

That evening, she sat alone in her tiny apartment, staring at her untouched sketchbook. The realization struck her: she was losing herself in trying to please everyone else.
        </p>
        <button class="nav-btn" onclick="goHome()">Back to Home</button>
        <button class="nav-btn" onclick="showChapter('chapter2')">Next Chapter</button>
    </div>

    <!-- Chapter 2 -->
    <div class="story-content" id="chapter2">
        <h2>Chapter 2: The First 'No'</h2>
        <p>A week later, Asha attended a workshop on personal boundaries. The speaker, a psychologist named Dr. Meera, introduced a concept that resonated with Asha: the power of “not.”

            “By saying no to what drains you, you’re saying yes to yourself,” Dr. Meera explained.
            
            Inspired, Asha decided to try it. When her coworker asked her to take on an extra project, Asha took a deep breath and said, “I can’t, I have too much on my plate.”
            
            The coworker looked surprised but didn’t argue. Asha felt a surge of relief—and a spark of pride.
            
            Over the next few weeks, Asha began to say “no” to favors that felt overwhelming or unnecessary. Each time, she felt lighter. She started carving out time for herself, sketching ideas for her art studio, and reconnecting with her passion.
            


            
        </p>
        
        <button class="nav-btn" onclick="showChapter('chapter1')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('chapter3')">Next Chapter</button>
    </div>

    <!-- Chapter 3 -->
    <div class="story-content" id="chapter3">
        <h2>Chapter 3: The Pushback</h2>
        <p>
            Not everyone took kindly to Asha’s newfound boundaries. Priya accused her of being selfish. “You used to be so dependable,” she said, her tone sharp.

Asha felt a pang of guilt but reminded herself of Dr. Meera’s words. “I’m still dependable,” she said calmly. “But I need to prioritize myself sometimes.”

Her family, too, struggled to adjust. “You’ve always been the glue that holds us together,” her mother said. “Why are you changing now?”

Asha explained, “I’m not changing who I am. I’m just making space for my own needs too.”

The backlash was difficult, but Asha stayed firm. For the first time in years, she felt in control of her life.

            </p>
        
        <button class="nav-btn" onclick="showChapter('chapter2')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('chapter4')">Next Chapter</button>
    </div>

    <!-- Chapter 4 -->
    <div class="story-content" id="chapter4">
        <h2>Chapter 4: The Freedom of Not</h2>
        <p>
            With her boundaries in place, Asha began to thrive. She turned one of her spare rooms into a mini art studio and spent her weekends experimenting with new techniques.

Opportunities started to emerge. An art gallery invited her to showcase her work, and her pieces received praise for their originality and depth.

She also found that her relationships improved. The people who truly cared about her began to respect her boundaries. Priya apologized, admitting, “I didn’t realize how much I was leaning on you. I’m proud of you for standing up for yourself.”

Asha smiled. “Thank you. It’s been a journey, but I’m finally learning to own my life.”


        </p>
        
        <button class="nav-btn" onclick="showChapter('chapter3')">Previous Chapter</button>
        <button class="nav-btn" onclick="showChapter('epilogue')">Next Chapter</button>
    </div>


    <!-- Epilogue -->
    <div class="story-content" id="epilogue">
        <h2>Epilogue</h2>
        <p>
            ears later, Asha stood in her own gallery, surrounded by her art and a supportive circle of friends and family. She had built a life that reflected her passions and values—a life she could be proud of.

Reflecting on her journey, she realized the true power of “not.” By saying no to what drained her, she had made room for what fulfilled her.

The word “no” wasn’t a rejection; it was a redirection—a path toward a life of purpose, balance, and joy.

And so, Asha’s story became an inspiration to those around her, a reminder that sometimes the greatest power lies in what we choose not to do.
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

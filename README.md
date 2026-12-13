📚 Unwritten Tales – E-Book Website
🌟 Project Overview

Unwritten Tales is a web-based e-book and storytelling platform where users can read, write, and share stories across different categories like fiction, mystery, biography, and more. Users can also like, comment, and save stories for later reading.

  Features
👤 User registration and login system
✍️ Write and publish stories
📖 Read stories by category (Fiction, Mystery, Biography, etc.)
💬 Comment on stories
❤️ Like stories
🔖 Save stories for later
👤 User profile with bio and social links
🖼️ Story images support
🔐 Secure login system with PHP sessions


🛠️ Tech Stack
Frontend: HTML, CSS, JavaScript
Backend: PHP
Database: MySQL
Server: Apache (XAMPP/WAMP recommended)

📁 Project Structure
Unwritten-Tales/
│
├── index.php
├── login.php
├── signup.php
├── logout.php
├── config.php
├── database.sql
│
├── stories.php
├── view-story.php
├── add-story.php
│
├── fiction.php
├── mystery.php
├── biography.php
├── nonfiction.php
├── historical.php
│
├── read-book-1.php
├── read-book-2.php
├── read-book-3.php
├── read-book-4.php
├── read-book-5.php
│
├── styles.css
├── script.js
├── reading-mode.js
│
├── images/
├── writer images/
├── book images/
│
└── README.md
⚙️ Installation Guide

1. Clone the repository: git clone https://github.com/your-username/unwritten-tales.git

2. Move project to server: Copy folder to: htdocs (XAMPP)

3. Create database: Open phpMyAdmin
Create database: unwritten_tales
Import:database.sql

4. Configure database connection: Edit config.php:
$host = "localhost";
$user = "root";
$password = "";
$database = "unwritten_tales";

5. Run project
Open browser: http://localhost/unwritten-tales/

🗄️ Database Schema
Includes tables:
users
stories
comments
likes
categories
saved_stories

## 📸 Project Screenshots (Click to View)

- 🏠 [Home Page](project-screenshots/01-home-page.png)
- 🔐 [Login Page](project-screenshots/02-login-page.png)
- 👤 [Profile Page](project-screenshots/03-profile-page.png)
- 🔍 [Search Book](project-screenshots/04-search-book.png)
- 📖 [Story Reader](project-screenshots/05-story-reader.png)
- 📝 [Posts & Drafts](project-screenshots/06-user-posts-drafts.png)
- ✍️ [Write Story Page](project-screenshots/08-write-story-page.png)
- 📚 [Book Initialization](project-screenshots/07-book-initialization.png)

📌 Future Improvements
AI story generator integration 🤖
Story recommendation system
Mobile responsive UI improvements
Admin dashboard
Real-time notifications

👨‍💻 Developer
Developed as a college/project work
Full-stack PHP + MySQL application

📄 License
This project is for educational purposes only.
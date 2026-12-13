# Unwritten Tales: E-Book & Storytelling Platform

**Unwritten Tales** is a full-stack web application that brings together digital book reading and community-driven creative writing. Users can browse books across multiple genres, customize their reading interface, publish original stories with cover imagery, and refine their drafts using integrated AI writing and grammar-checking tools.

---

## Table of Contents

- [Project Overview](#project-overview)
- [Key Features](#key-features)
- [Technology Stack](#technology-stack)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Installation and Setup](#installation-and-setup)
- [Project Screenshots](#project-screenshots)
- [Author](#author)

---

## Project Overview

Unwritten Tales serves both readers and independent writers within a single platform. Readers can discover titles across Fiction, Mystery, Biography, Non-Fiction, and Historical genres, maintain a personal reading library, and adjust typography and reading modes for comfort. Writers can draft and publish original stories, generate titles or synopses via OpenAI, check grammar via LanguageTool, and engage with readers through likes, comments, and bookmarks.

---

## Key Features

### 1. User Management
- User registration, login, and session-based authentication.
- Customizable user profiles with personal details, biography, profile photo, and social media links.

### 2. Reading Experience
- Browse and search books across **Fiction**, **Mystery**, **Biography**, **Non-Fiction**, and **Historical** categories.
- Dedicated book reading views with progress continuation and personal library management.

### 3. Storytelling and Publishing
- Create, format, and publish original stories with titles and uploaded cover images.
- View and manage published stories directly from user profiles.

### 4. Community Interaction
- Like and comment on published stories.
- Save stories to a personal reading list for later access.
- Explore stories contributed by other community members.

### 5. AI and Writing Assistance
- **Title Generation:** AI-assisted title suggestions powered by the OpenAI API.
- **Synopsis Generation:** Automated story summaries generated from draft content.
- **Grammar Checking:** Real-time proofreading and grammar verification via the LanguageTool API.

### 6. Reading Customization
- Toggleable distraction-free reading mode.
- Adjustable font styles and font sizes for comfortable long-form reading.

---

## Technology Stack

| Layer / Tool | Technology | Purpose |
| :--- | :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript | Page structure, responsive layout, and reading-mode controls |
| **Backend** | PHP | Server-side logic, authentication, and API endpoints |
| **Database** | MySQL | Relational storage for users, stories, comments, likes, and libraries |
| **Local Server** | Apache (XAMPP) | Local web server and PHP/MySQL runtime environment |
| **AI & NLP APIs** | OpenAI API, LanguageTool API | Title/synopsis generation and automated grammar checking |

---

## Project Structure

```text
Unwritten-Tales/
├── index.php               # Landing and featured books page
├── login.php               # User login interface
├── signup.php              # User registration interface
├── signup_process.php      # Registration form handler
├── logout.php              # Session termination handler
├── config.php              # Database and API configuration
│
├── add-story.php           # Story creation editor
├── submit_story.php        # Story submission and image upload handler
├── stories.php             # Community stories feed
├── view-story.php          # Individual story view and discussion page
├── submit_comment.php      # Comment submission handler
│
├── profile.php             # User profile and published stories management
├── biography.php           # Biography genre catalog
├── fiction.php             # Fiction genre catalog
├── mystery.php             # Mystery genre catalog
├── nonfiction.php          # Non-Fiction genre catalog
├── historical.php          # Historical genre catalog
│
├── library.php             # User's saved books and reading list
├── read-book-1.php         # Book reader view 1
├── read-book-2.php         # Book reader view 2
├── read-book-3.php         # Book reader view 3
├── read-book-4.php         # Book reader view 4
├── read-book-5.php         # Book reader view 5
│
├── generate-ai.php         # OpenAI synopsis generation endpoint
├── generate-title.php      # OpenAI title generation endpoint
│
├── styles.css              # Global application stylesheet
├── script.js               # General UI interactivity
├── reading-mode.js         # Font style, font size, and reading mode logic
│
├── images/                 # Book covers, story uploads, and UI assets
├── project-screenshots/    # Screenshots for documentation
├── database.sql            # MySQL database schema and initial data
└── README.md               # Project documentation
```

---

## Database Schema

The supplied `database.sql` file initializes the `unwritten_tales` database with the following tables:

| Table | Description |
| :--- | :--- |
| `users` | Stores account credentials, profile details, avatars, and social links |
| `stories` | Stores published story titles, body content, cover images, and author IDs |
| `categories` | Stores genre classifications for books and stories |
| `comments` | Stores reader comments linked to specific stories and users |
| `likes` | Tracks user likes on published stories |
| `saved_stories` | Tracks stories bookmarked by users for later reading |

---

## Installation and Setup

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (with Apache and MySQL)
- PHP 7.4 or higher
- Web browser and code editor (VS Code recommended)

### Step 1: Clone the Repository

```bash
git clone [https://github.com/shrutikasarnaik/Unwritten-Tales.git](https://github.com/shrutikasarnaik/Unwritten-Tales.git)
```

### Step 2: Move Project to XAMPP Directory

Move the cloned folder into your XAMPP `htdocs` directory:

```text
C:\xampp\htdocs\Unwritten-Tales
```

### Step 3: Start Local Servers

Open the **XAMPP Control Panel** and start both **Apache** and **MySQL**.

### Step 4: Import the Database

1. Open `http://localhost/phpmyadmin/` in your browser.
2. Create a new database named `unwritten_tales`.
3. Select `unwritten_tales` from the left sidebar and open the **Import** tab.
4. Choose `database.sql` from the project root and click **Go**.

### Step 5: Configure Database and API Keys

Open `config.php` and verify your local database credentials and API keys:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "unwritten_tales";
```

*(Note: Keep your OpenAI API keys and database credentials private. Never commit real keys to a public repository.)*

### Step 6: Run the Application

Open your browser and navigate to:

```text
http://localhost/Unwritten-Tales/
```

---

## Project Screenshots

| Home Page | Login Page |
| :---: | :---: |
| ![Home Page](project-screenshots/home.png) | ![Login Page](project-screenshots/login.png) |

*(Update the image filenames above to match the exact files inside your `project-screenshots/` folder.)*

---

## Author

**Shrutika Vasantrao Sarnaik**  
M.Sc. Computer Science  
Deccan Education Society's Fergusson College (Autonomous), Pune  
- **GitHub:** [github.com/shrutikasarnaik](https://github.com/shrutikasarnaik)

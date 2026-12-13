<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Try Premium - Unwritten Tales</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General Styling */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: #222;
            padding: 20px;
            color: white;
        } 

        header .logo img {
    width: 60px; /* Adjust size as needed */
    height: 60px; /* Ensures it's a perfect circle */
    border-radius: 50%; /* Makes it circular */
    object-fit: cover; /* Ensures the image fits well inside the circle */
}

        

        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            text-align: center;
        }

        nav ul li {
            display: inline-block;
            margin: 0 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            text-transform: uppercase;
            font-weight: bold;
            padding: 10px;
            display: inline-block;
            transition: all 0.3s ease;
        }

        nav ul li a:hover {
            background-color: #6C4F37;
            border-radius: 5px;
        }

        .search-container {
            display: inline-block;
            position: relative;
        }

        .search-input {
            padding: 10px;
            font-size: 14px;
            border: 2px solid #ddd;
            border-radius: 5px;
            width: 200px;
        }

        .search-btn {
            position: absolute;
            right: 0;
            top: 0;
            border: none;
            background: none;
            padding: 10px;
            cursor: pointer;
        }

        .search-icon {
            width: 20px;
            height: auto;
        }
        /* Premium Content Section Styling */
        .premium-content {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: #ffffff; /* White background */
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .premium-content h1 {
            color: #000000; /* Black heading */
            margin-bottom: 1rem;
        }

        .premium-content p {
            line-height: 1.6;
            margin-bottom: 1.5rem;
            color: #333333; /* Dark gray text */
        }

        /* Features List Styling */
        .features-list {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 2rem;
        }

        .features-list li {
            margin-bottom: 0.5rem;
            color: #333333; /* Dark gray text */
        }

        /* Pricing Section Styling */
        .pricing-section {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 3rem;
        }

        .pricing-card {
            background-color: #000000; /* Black background for cards */
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 300px;
            text-align: center;
            color: #ffffff; /* White text */
        }

        .pricing-card h3 {
            margin-bottom: 1rem;
            color: #ffffff; /* White heading */
            font-size: 1.5rem;
        }

        .pricing-card p {
            font-size: 1.2rem;
            font-weight: bold;
            color: #ffffff; /* White text for price */
            margin-bottom: 1rem;
        }

        .pricing-card button {
            background-color: #ffffff; /* White button */
            color: #000000; /* Black text on button */
            padding: 0.7rem 1.5rem;
            font-size: 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .pricing-card button:hover {
            background-color: #333333; /* Dark gray background on hover */
            color: #ffffff; /* White text on hover */
        }

        /* Footer Styling */
        footer {
            text-align: center;
            padding: 1rem;
            background-color: #000000; /* Black footer */
            color: white;
            margin-top: 2rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }

            header nav {
                margin-top: 1rem;
                justify-content: flex-start;
                gap: 1rem;
            }

            .pricing-section {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
    <!-- Header -->
    <!-- <header>
        <div class="logo">Unwritten Tales</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="try-premium.php">Try Premium</a>
        </nav>
    </header> -->

    <!-- Premium Content Section -->
    <div class="premium-content">
        <h1>Try Premium</h1>
        <p>Unlock the full potential of Unwritten Tales by upgrading to our Premium Membership. With premium, you get exclusive access to:</p>
        <ul class="features-list">
            <li>Ad-free reading and writing experience.</li>
            <li>Access to exclusive premium-only ebooks and stories.</li>
            <li>Priority support and assistance.</li>
            <li>Customizable themes and layouts for your ebook workspace.</li>
            <li>Early access to newly launched books and author updates.</li>
        </ul>

        <!-- Pricing Section -->
        <div class="pricing-section">
            <div class="pricing-card">
                <h3>Monthly Plan</h3>
                <p>₹199/month</p>
                <button onclick="window.location.href='subscribe.php'" aria-label="Subscribe to the Monthly Plan">Subscribe</button>
            </div>
            <div class="pricing-card">
                <h3>Yearly Plan</h3>
                <p>₹1,999/year</p>
                <button onclick="window.location.href='subscribe.php'" aria-label="Subscribe to the Yearly Plan">Subscribe</button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2025 Unwritten Tales. All rights reserved.
    </footer>
    <script src="reading-mode.js"></script>
</body>
</html>

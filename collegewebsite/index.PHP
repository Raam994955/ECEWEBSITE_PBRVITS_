<?php
// index.php - Main Homepage

// Include database connection file
require_once 'db_connect.php'; 

// Fetch latest announcements from the database (e.g., top 3)
$latest_announcements = [];
$sql_announcements = "SELECT id, title, published_date FROM announcements ORDER BY published_date DESC LIMIT 3";
if ($result_announcements = mysqli_query($conn, $sql_announcements)) {
    if (mysqli_num_rows($result_announcements) > 0) {
        while ($row_announcements = mysqli_fetch_assoc($result_announcements)) {
            $latest_announcements[] = $row_announcements;
        }
        mysqli_free_result($result_announcements);
    }
} else {
    // In a public page, display a user-friendly error or log it
    // error_log("Database error fetching latest announcements: " . mysqli_error($conn));
}

// Fetch latest events from the database (e.g., top 3)
$latest_events = [];
$sql_events = "SELECT id, title, event_date, event_time, location FROM events ORDER BY event_date DESC LIMIT 3";
if ($result_events = mysqli_query($conn, $sql_events)) {
    if (mysqli_num_rows($result_events) > 0) {
        while ($row_events = mysqli_fetch_assoc($result_events)) {
            $latest_events[] = $row_events;
        }
        mysqli_free_result($result_events);
    }
} else {
    // error_log("Database error fetching latest events: " . mysqli_error($conn));
}


// Close connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | PBR VITS ECE Department</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
    <div class="header-content">
        <div class="logo">
            <img src="uploads/gallery/L LOGO.jpeg" alt="College Logo">
        </div>
        <h1>P.B.R  Visvodaya Institute of Technology & Science</h1>
        <p>Department of Electronics & Communication Engineering</p>
    </div>
</header>
    <nav>
        <div class="nav-toggle" id="navToggle">
            <i class="fas fa-bars"></i>
        </div>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="academics.php">Academics</a></li>
            <li><a href="events.php">Events</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="achievements.php">Achievements</a></li>
            <li><a href="announcements.php">Announcements</a></li>
            <li><a href="research.php">Research</a></li>
            <li><a href="faculty.php">Faculty</a></li>
            <li><a href="placements.php">Placements</a></li>
            <li><a href="admissions.php">Admissions</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="admin/admin_login.php" style="background-color: #ff5722; border-radius: 5px;">Admin Login</a></li>
        </ul>
    </nav>
    <main class="main-content">
        <section class="hero-section">
            <div class="hero-image" style="background-image: url('images/hero_background.jpg');">
            </div>
            <div class="hero-text">
                <h2>Innovating the Future of Electronics & Communication</h2>
                <p>Empowering minds, fostering innovation, and shaping the technological leaders of tomorrow.</p>
                <a href="about.php" class="btn">About Department</a>
            </div>
        </section>

        <section class="container homepage-sections">
            <div class="section-block">
                <h3>Welcome to ECE</h3>
                <p>The Department of Electronics & Communication Engineering at PBRVITS is committed to providing a comprehensive and cutting-edge education in the rapidly evolving fields of electronics, communication systems, signal processing, and embedded systems. Our curriculum is designed to meet the demands of the global industry, fostering innovation, critical thinking, and problem-solving skills among our students.</p>
                <a href="about.php" class="link-more">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="section-block">
                <h3>Latest Announcements</h3>
                <?php if (empty($latest_announcements)) : ?>
                    <p style="text-align: center; color: #777;">No recent announcements.</p>
                <?php else : ?>
                    <ul>
                        <?php foreach ($latest_announcements as $announcement) : ?>
                        <li>
                            <a href="announcements.php#ann<?php echo $announcement['id']; ?>">
                                <?php echo htmlspecialchars($announcement['title']); ?> (<?php echo $announcement['published_date']; ?>)
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <a href="announcements.php" class="link-more">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="section-block">
                <h3>Upcoming Events</h3>
                <?php if (empty($latest_events)) : ?>
                    <p style="text-align: center; color: #777;">No upcoming events.</p>
                <?php else : ?>
                    <ul>
                        <?php foreach ($latest_events as $event) : ?>
                        <li>
                            <a href="events.php#event<?php echo $event['id']; ?>">
                                <?php echo htmlspecialchars($event['title']); ?> (<?php echo $event['event_date']; ?>)
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <a href="events.php" class="link-more">View All <i class="fas fa-arrow-right"></i></a>
            </div>
        </section>
    </main>
    <div class="chat-icon" id="openChat">
        <i class="fas fa-comments"></i>
        <span class="chat-text">Chat</span>
    </div>

    <div class="chat-board" id="chatBoard">
        <div class="chat-header">
            <h3>Connect with Us</h3>
            <span class="close-chat" id="closeChat">×</span>
        </div>
        <div class="chat-messages" id="chatMessages">
            <p>Welcome! How can we help you today?</p>
        </div>
        <div class="chat-input">
            <input type="text" id="chatInput" placeholder="Type your message...">
            <button id="sendMessage"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 PBR VITS STUDENT R23 319 (RAMINENI RAJESH). All Rights Reserved. | Designed for Excellence in ECE.</p>
        <div class="footer-social">
            <a href="https://rajeshramineni.infy.uk/?i=1" target="_blank"><i class="fas fa-globe"></i></a>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
            
        </div>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
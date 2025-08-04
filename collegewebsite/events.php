<?php
// events.php - Public Events Page

// Include database connection file
require_once 'db_connect.php'; // Path from root to db_connect.php in root

// Fetch events from the database
$events = [];
$sql = "SELECT id, title, description, event_date, event_time, location, registration_link FROM events ORDER BY event_date DESC";
if ($result = mysqli_query($conn, $sql)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $events[] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    echo "Error: Could not retrieve events. Please try again later.";
}

// Close connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events | PBR VITS ECE Department</title>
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
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php" >About Us</a></li> 
            <li><a href="academics.html">Academics</a></li>
            <li><a href="events.php"class="active">Events</a></li>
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
        <section class="container">
            <h2 class="section-title">Upcoming Events</h2>

            <?php if (empty($events)) : ?>
                <p style="text-align: center; color: #777;">No upcoming events at this time.</p>
            <?php else : ?>
                <?php
                $hasUpcoming = false;
                $hasPast = false;
                foreach ($events as $event) {
                    if (strtotime($event['event_date']) >= strtotime(date('Y-m-d'))) {
                        $hasUpcoming = true;
                    } else {
                        $hasPast = true;
                    }
                }
                ?>

                <?php if ($hasUpcoming) : ?>
                    <?php foreach ($events as $event) : ?>
                        <?php if (strtotime($event['event_date']) >= strtotime(date('Y-m-d'))) : ?>
                        <div class="event-item">
                            <div class="event-date">
                                <span class="day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                                <span class="month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                                <span class="year"><?php echo date('Y', strtotime($event['event_date'])); ?></span>
                            </div>
                            <div class="event-details">
                                <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                                <?php if (!empty($event['description'])) : ?>
                                    <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                                <?php endif; ?>
                                <p class="location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></p>
                                <?php if (!empty($event['registration_link'])) : ?>
                                    <a href="<?php echo htmlspecialchars($event['registration_link']); ?>" target="_blank">Register Here</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if ($hasPast) : ?>
                    <h2 class="section-title" style="margin-top: 50px;">Past Events</h2>
                    <?php foreach ($events as $event) : ?>
                        <?php if (strtotime($event['event_date']) < strtotime(date('Y-m-d'))) : ?>
                        <div class="event-item past">
                            <div class="event-date">
                                <span class="day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                                <span class="month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                                <span class="year"><?php echo date('Y', strtotime($event['event_date'])); ?></span>
                            </div>
                            <div class="event-details">
                                <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                                <?php if (!empty($event['description'])) : ?>
                                    <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                                <?php endif; ?>
                                <p class="location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></p>
                                <?php if (!empty($event['registration_link'])) : ?>
                                    <a href="<?php echo htmlspecialchars($event['registration_link']); ?>" target="_blank">View Details</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

            <?php endif; ?>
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
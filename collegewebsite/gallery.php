<?php
// gallery.php - Public Gallery Page

// Include database connection file
require_once 'db_connect.php'; // Path from root to db_connect.php in root

// Define upload directory (relative to this page)
$upload_dir = 'uploads/gallery/';

// Fetch gallery images from the database
$gallery_images = [];
$sql = "SELECT id, filename, caption, upload_date FROM gallery_images ORDER BY upload_date DESC";
if ($result = mysqli_query($conn, $sql)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $gallery_images[] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    echo "Error: Could not retrieve gallery images. Please try again later.";
}

// Close connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | PBR VITS ECE Department</title>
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
            <li><a href="events.php">Events</a></li>
            <li><a href="gallery.php"class="active">Gallery</a></li>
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
            <h2 class="section-title">Our Photo Gallery</h2>
            <p style="text-align: center; margin-bottom: 30px; color: #666;">Explore moments from our campus life, events, and innovative projects.</p>

            <div class="gallery-grid">
                <?php if (empty($gallery_images)) : ?>
                    <p style="text-align: center; color: #777; width: 100%;">No images in the gallery yet.</p>
                <?php else : ?>
                    <?php foreach ($gallery_images as $image) : ?>
                    <div class="gallery-item">
                        <img src="<?php echo $upload_dir . htmlspecialchars($image['filename']); ?>" alt="<?php echo htmlspecialchars($image['caption']); ?>">
                        <div class="gallery-item-caption">
                            <p><?php echo htmlspecialchars($image['caption']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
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
        <p>&copy; 2025 [Your College Name]. All Rights Reserved. | Designed for Excellence in ECE.</p>
        <div class="footer-social">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
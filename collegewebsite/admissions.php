<?php
// admissions.php - Public Admissions Page

// Include database connection file
require_once 'db_connect.php'; // Path from root to db_connect.php in root

// Fetch admissions info from the database, grouped by program level
$admissions_by_level = [];
$sql = "SELECT id, program_level, title, content, link_text, link_url FROM admissions ORDER BY program_level ASC, display_order ASC";
if ($result = mysqli_query($conn, $sql)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $admissions_by_level[$row['program_level']][] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    echo "Error: Could not retrieve admissions information. Please try again later.";
}

// Close connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admissions | PBR VITS ECE Department</title>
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
            <li><a href="about.php">About Us</a></li>
            <li><a href="academics.php">Academics</a></li>
            <li><a href="events.php">Events</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="achievements.php">Achievements</a></li>
            <li><a href="announcements.php">Announcements</a></li>
            <li><a href="research.php">Research</a></li>
            <li><a href="faculty.php">Faculty</a></li>
            <li><a href="placements.php">Placements</a></li>
            <li><a href="admissions.php" class="active">Admissions</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="admin/admin_login.php" style="background-color: #ff5722; border-radius: 5px;">Admin Login</a></li>
        </ul>
    </nav>
    <main class="main-content">
        <section class="container">
            <h2 class="section-title">Admissions to ECE Programs</h2>
            <p style="text-align: center; margin-bottom: 30px; color: #666;">Your journey to an exciting career in Electronics & Communication Engineering starts here.</p>

            <?php if (empty($admissions_by_level)) : ?>
                <p style="text-align: center; color: #777;">No admissions information available at this time.</p>
            <?php else : ?>
                <?php foreach ($admissions_by_level as $level => $items) : ?>
                    <div class="admission-step">
                        <h3><?php echo htmlspecialchars($level); ?></h3>
                        <?php foreach ($items as $item) : ?>
                            <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                            <p><?php echo nl2br(htmlspecialchars($item['content'])); ?></p>
                            <?php if (!empty($item['link_url'])) : ?>
                                <p><a href="<?php echo htmlspecialchars($item['link_url']); ?>" target="_blank" class="btn"><?php echo htmlspecialchars($item['link_text'] ?: 'Learn More'); ?></a></p>
                            <?php endif; ?>
                            <hr style="border-top: 1px dashed #eee; margin: 15px 0;">
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <p style="text-align: center; margin-top: 30px;">
                <a href="docs/admissions_brochure.pdf" class="btn" download>Download Admissions Brochure</a>
            </p>
        </section>
    </main>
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
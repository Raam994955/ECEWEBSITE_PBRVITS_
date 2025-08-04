

<?php
// faculty.php - Public Faculty Page

// Include database connection file
require_once 'db_connect.php'; // Path from root to db_connect.php in root

// Define upload directory for faculty images (relative to this page)
$upload_dir = 'uploads/faculty/';

// Fetch faculty members from the database
$faculty_members = [];
$sql = "SELECT id, name, designation, qualification, research_interests, email, profile_image FROM faculty ORDER BY name ASC";
if ($result = mysqli_query($conn, $sql)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $faculty_members[] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    echo "Error: Could not retrieve faculty members. Please try again later.";
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty | PBR VITS ECE Department</title>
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
            <li><a href="faculty.php" class="active">Faculty</a></li>
            <li><a href="placements.php">Placements</a></li>
            <li><a href="admissions.php">Admissions</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="admin/admin_login.php" style="background-color: #ff5722; border-radius: 5px;">Admin Login</a></li>
        </ul>
    </nav>
    <main class="main-content">
        <section class="container">
            <h2 class="section-title">Our Esteemed Faculty</h2>
            <p style="text-align: center; margin-bottom: 30px; color: #666;">Dedicated educators and researchers committed to shaping future engineers.</p>

            <div class="faculty-grid">
                <?php if (empty($faculty_members)) : ?>
                    <p style="text-align: center; color: #777; width: 100%;">No faculty members found at this time.</p>
                <?php else : ?>
                    <?php foreach ($faculty_members as $faculty) : ?>
                    <div class="faculty-card">
                        <?php if (!empty($faculty['profile_image'])) : ?>
                            <img src="<?php echo htmlspecialchars($upload_dir . $faculty['profile_image']); ?>" alt="<?php echo htmlspecialchars($faculty['name']); ?> Profile">
                        <?php else : ?>
                            <img src="images/placeholder_profile.png" alt="No Image">
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($faculty['name']); ?></h3>
                        <p><?php echo htmlspecialchars($faculty['designation']); ?></p>
                        <?php if (!empty($faculty['qualification'])) : ?>
                            <p><?php echo htmlspecialchars($faculty['qualification']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($faculty['research_interests'])) : ?>
                            <p><strong>Research:</strong> <?php echo htmlspecialchars(substr($faculty['research_interests'], 0, 50)); ?>...</p>
                        <?php endif; ?>
                        <a href="mailto:<?php echo htmlspecialchars($faculty['email']); ?>" class="email"><?php echo htmlspecialchars($faculty['email']); ?></a>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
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
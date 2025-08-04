<?php
// achievements.php - Public Achievements Page

// No database connection needed here for now, as content is static.
// If you plan to make 'Achievements' content dynamic from admin panel,
// then uncomment the following line and add database fetching logic:
// require_once 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achievements | PBR VITS ECE Department</title>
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
            <li><a href="achievements.php" class="active">Achievements</a></li> <li><a href="announcements.php">Announcements</a></li>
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
            <h2 class="section-title">Our Department's Achievements</h2>
            <p style="text-align: center; margin-bottom: 30px; color: #666;">Celebrating the successes of our students and faculty in various fields.</p>

            <ul class="achievement-list">
                <li class="achievement-item">
                    <h3>Student Project Wins National Robotics Challenge</h3>
                    <p>A team of final-year ECE students, "Circuit Breakers," secured 1st place in the national robotics challenge for their autonomous waste segregation robot.</p>
                    <span class="date"><i class="fas fa-calendar-alt"></i> June 2025</span>
                </li>
                <li class="achievement-item">
                    <h3>Faculty Research Paper Published in IEEE Journal</h3>
                    <p>Dr. Priya Singh's research paper on "Energy-Efficient Communication Protocols for IoT Devices" has been published in the prestigious IEEE Transactions on Wireless Communications.</p>
                    <span class="date"><i class="fas fa-calendar-alt"></i> May 2025</span>
                </li>
                <li class="achievement-item">
                    <h3>Alumni Startup Secures Seed Funding</h3>
                    <p>Alumnus Mr. Rajesh Kumar (Batch 2018) raised $1 Million in seed funding for his startup, "SmartGrid Solutions," focusing on intelligent energy management.</p>
                    <span class="date"><i class="fas fa-calendar-alt"></i> April 2025</span>
                </li>
                <li class="achievement-item">
                    <h3>Department Receives "Excellence in Innovation" Award</h3>
                    <p>Recognized by the National Council for Engineering Education for our innovative teaching methodologies and industry-aligned research output.</p>
                    <span class="date"><i class="fas fa-calendar-alt"></i> March 2025</span>
                </li>
                <li class="achievement-item">
                    <h3>Students Secure Top Ranks in GATE Exam</h3>
                    <p>Five of our ECE graduates achieved top 100 ranks in the Graduate Aptitude Test in Engineering (GATE) 2025.</p>
                    <span class="date"><i class="fas fa-calendar-alt"></i> February 2025</span>
                </li>
            </ul>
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
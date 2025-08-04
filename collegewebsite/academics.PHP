<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academics | PBR VITS ECE Department</title>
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
            <li><a href="academics.html"class="active">Academics</a></li>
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
        <section class="container">
            <h2 class="section-title">Our Academic Programs</h2>

            <div class="program-card">
                <h3>Bachelor of Technology (B.Tech) in Electronics & Communication Engineering</h3>
                <p>Our flagship undergraduate program provides a strong foundation in the core principles of ECE. The curriculum is regularly updated to incorporate the latest technological advancements and industry demands.</p>
                <h4>Key Course Areas:</h4>
                <ul>
                    <li>Analog and Digital Electronics</li>
                    <li>Communication Systems (Analog, Digital, Wireless)</li>
                    <li>Signal Processing (Digital Signal Processing, Image Processing)</li>
                    <li>Microprocessors and Microcontrollers</li>
                    <li>VLSI Design and Embedded Systems</li>
                    <li>Control Systems</li>
                    <li>Antennas and Wave Propagation</li>
                    <li>Computer Networks</li>
                    <li>Elective options in IoT, AI/ML, Robotics, Biomedical Electronics, etc.</li>
                </ul>
                <a href="#" class="btn">Download B.Tech Syllabus (PDF)</a>
            </div>

            <div class="program-card">
                <h3>Master of Technology (M.Tech) Programs</h3>
                <p>We offer specialized postgraduate programs designed to provide in-depth knowledge and research expertise in critical ECE domains. Our M.Tech programs prepare students for advanced roles in R&D, academia, and specialized industries.</p>
                <h4>Specializations Offered:</h4>
                <ul>
                    <li>VLSI Design & Embedded Systems</li>
                    <li>Communication Systems Engineering</li>
                    <li>Signal Processing</li>
                    <li>IoT & Sensor Networks</li>
                </ul>
                <a href="#" class="btn">Explore M.Tech Programs</a>
            </div>

            <div class="program-card">
                <h3>Doctoral (Ph.D.) Program</h3>
                <p>The department encourages and supports doctoral research in cutting-edge areas of Electronics & Communication Engineering. Scholars work under the guidance of experienced faculty on innovative and impactful projects.</p>
                <h4>Key Research Domains:</h4>
                <ul>
                    <li>5G and Beyond Communication Technologies</li>
                    <li>Low Power VLSI Design</li>
                    <li>Advanced Signal and Image Processing</li>
                    <li>Internet of Things (IoT) and Cyber-Physical Systems</li>
                    <li>Robotics and Automation</li>
                    <li>Bio-Medical Electronics</li>
                </ul>
                <a href="#" class="btn">Learn about Ph.D. Admissions</a>
            </div>

            <div class="program-card">
                <h3>Program Educational Objectives (PEOs)</h3>
                <p>Our graduates are expected to achieve the following within a few years of graduation:</p>
                <ul>
                    <li>Be successful professionals or entrepreneurs in the electronics and communication industry or related fields.</li>
                    <li>Pursue higher education or research in globally reputed institutions.</li>
                    <li>Demonstrate ethical leadership and contribute to societal needs through technological solutions.</li>
                </ul>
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
            <span class="close-chat" id="closeChat">&times;</span>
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
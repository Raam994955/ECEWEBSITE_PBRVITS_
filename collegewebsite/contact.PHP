
<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | PBR VITS ECE Department</title>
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
            <li><a href="academics.html">Academics</a></li>
            <li><a href="events.php">Events</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="achievements.php">Achievements</a></li>
            <li><a href="announcements.php">Announcements</a></li>
            <li><a href="research.php">Research</a></li>
            <li><a href="faculty.php">Faculty</a></li>
            <li><a href="placements.php">Placements</a></li>
            <li><a href="admissions.php">Admissions</a></li>
            <li><a href="contact.php"class="active">Contact</a></li>
            <li><a href="admin/admin_login.php" style="background-color: #ff5722; border-radius: 5px;">Admin Login</a></li>
        </ul>
    </nav>
    <main class="main-content">
        <section class="container">
            <h2 class="section-title">Contact the ECE Department</h2>
            <p style="text-align: center; margin-bottom: 30px; color: #666;">We're here to help! Reach out to us for any queries.</p>

            <div class="contact-info">
                <div class="contact-card">
                    <i class="fas fa-map-marker-alt icon"></i>
                    <h3>Our Location</h3>
                    <p>Department of Electronics & Communication Engineering</p>
                    <p>[Your College Name]</p>
                    <p>[Street Address, Building Name/Number]</p>
                    <p>[City, State, Pin Code]</p>
                </div>
                <div class="contact-card">
                    <i class="fas fa-phone icon"></i>
                    <h3>Phone</h3>
                    <p>General Inquiries: +91-XXXXXXXXXX</p>
                    <p>Admissions: +91-YYYYYYYYYY</p>
                    <p>Placements: +91-ZZZZZZZZZZ</p>
                    <p style="font-size: 0.9em; color: #777;">(Available Monday - Friday, 9 AM - 5 PM)</p>
                </div>
                <div class="contact-card">
                    <i class="fas fa-envelope icon"></i>
                    <h3>Email</h3>
                    <p><a href="mailto:ece.hod@college.edu">HOD's Office: ece.hod@college.edu</a></p>
                    <p><a href="mailto:admissions.ece@college.edu">Admissions: admissions.ece@college.edu</a></p>
                    <p><a href="mailto:placement.ece@college.edu">Placements: placement.ece@college.edu</a></p>
                    <p><a href="mailto:info.ece@college.edu">General Info: info.ece@college.edu</a></p>
                </div>
            </div>

            <div class="contact-map">
                <h3 class="section-title" style="font-size: 1.8em;">Find Us on Map</h3>
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15282.887262791845!2d78.38885669999999!3d17.43003005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcbd8262f392945%3A0xc095033c46b5a3e1!2sJNTUH%20College%20of%20Engineering%2C%20Hyderabad!5e0!3m2!1sen!2sin!4v1678280000000!5m2!1sen!2sin"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                <p style="font-size: 0.9em; color: #777; margin-top: 10px;">(Please note: This is a placeholder map for demonstration.)</p>
            </div>

            <h3 class="section-title" style="font-size: 1.8em; margin-top: 50px;">Send Us a Message</h3>
            <div class="container" style="background-color: #f9f9f9;">
                <form action="#" method="POST" class="admin-form"> <div class="form-group">
                        <label for="fullName">Your Name</label>
                        <input type="text" id="fullName" name="fullName" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Your Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="admin-form-btn">Send Message</button>
                </form>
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
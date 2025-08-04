<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research & Labs | PBR VITS ECE Department</title>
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
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="academics.html">Academics</a></li>
            <li><a href="events.html">Events</a></li>
            <li><a href="gallery.html">Gallery</a></li>
            <li><a href="achievements.html">Achievements</a></li>
            <li><a href="announcements.php">Announcements</a></li>
            <li><a href="research.html" class="active">Research</a></li>
            <li><a href="faculty.html">Faculty</a></li>
            <li><a href="placements.html">Placements</a></li>
            <li><a href="admissions.html">Admissions</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="admin/admin_login.html" style="background-color: #ff5722; border-radius: 5px;">Admin Login</a></li>
        </ul>
    </nav>
    <main class="main-content">
        <section class="container">
            <h2 class="section-title">Research & Innovation</h2>
            <p style="text-align: center; margin-bottom: 30px; color: #666;">Fostering a culture of innovation and scientific inquiry.</p>

            <div class="homepage-sections">
                <div class="research-area-card">
                    <h3>Key Research Areas</h3>
                    <ul>
                        <li><i class="fas fa-wifi"></i> Wireless & 5G Communication</li>
                        <li><i class="fas fa-microchip"></i> VLSI Design & Embedded Systems</li>
                        <li><i class="fas fa-robot"></i> Internet of Things (IoT) & AI in ECE</li>
                        <li><i class="fas fa-wave-square"></i> Signal & Image Processing</li>
                        <li><i class="fas fa-diagnoses"></i> Biomedical Electronics & Instrumentation</li>
                        <li><i class="fas fa-broadcast-tower"></i> Antennas & Microwave Engineering</li>
                    </ul>
                </div>

                <div class="research-area-card">
                    <h3>Advanced Research Laboratories</h3>
                    <ul class="lab-list">
                        <li><strong>Advanced Communication Systems Lab:</strong> Equipped with SDRs, network analyzers, and antenna test beds.</li>
                        <li><strong>VLSI & Embedded Systems Lab:</strong> Featuring Cadence, Xilinx, and Mentor Graphics software with FPGA/ASIC design kits.</li>
                        <li><strong>IoT Innovation Hub:</strong> Dedicated space for IoT device prototyping, sensor integration, and cloud connectivity.</li>
                        <li><strong>Digital Signal Processing Lab:</strong> High-performance computing for audio, image, and video processing research.</li>
                        <li><strong>Microwave & Optical Communication Lab:</strong> For research in high-frequency circuits and fiber optics.</li>
                    </ul>
                </div>

                <div class="research-area-card">
                    <h3>Ongoing Projects & Collaborations</h3>
                    <p>Our faculty and students are actively involved in several government-funded and industry-sponsored research projects. We collaborate with leading organizations to ensure our research has real-world impact.</p>
                    <h4>Recent Projects:</h4>
                    <ul>
                        <li>Smart City Surveillance System (Sponsored by [Govt. Agency])</li>
                        <li>AI-Powered Health Monitoring Wearable (In collaboration with [Industry Partner])</li>
                        <li>5G mmWave Antenna Design for Rural Connectivity</li>
                    </ul>
                    <a href="#" class="link-more">View All Projects</a>
                </div>
            </div>
        </section>

        <section class="container" style="margin-top: 30px;">
            <h2 class="section-title">Publications</h2>
            <p style="text-align: center; margin-bottom: 30px; color: #666;">Showcasing our contributions to the academic and scientific community.</p>

            <div class="announcement-item">
                <h3>Journal Publication: "Efficient ML Model for IoT Edge Devices"</h3>
                <span class="date"><i class="fas fa-calendar-alt"></i> [Journal Name], Vol X, No Y, Z-Z, 2025</span>
                <p>Authored by Dr. Rohit Sharma & Ms. Anjali Devi (Research Scholar)</p>
                <a href="#">View Publication</a>
            </div>
            <div class="announcement-item">
                <h3>Conference Paper: "Novel Antenna Design for 6G Applications"</h3>
                <span class="date"><i class="fas fa-calendar-alt"></i> IEEE XYZ Conference, [City], 2025</span>
                <p>Authored by Prof. S.K. Gupta & Mr. Vikas Mehta (B.Tech Student)</p>
                <a href="#">View Publication</a>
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
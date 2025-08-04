<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placements | PBR VITS ECE Department</title>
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
            <li><a href="announcements.html">Announcements</a></li>
            <li><a href="research.html">Research</a></li>
            <li><a href="faculty.html">Faculty</a></li>
            <li><a href="placements.html" class="active">Placements</a></li>
            <li><a href="admissions.html">Admissions</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="admin/admin_login.html" style="background-color: #ff5722; border-radius: 5px;">Admin Login</a></li>
        </ul>
    </nav>
    <main class="main-content">
        <section class="container">
            <h2 class="section-title">Career Opportunities & Placements</h2>
            <p style="text-align: center; margin-bottom: 30px; color: #666;">Our ECE graduates are highly sought after by leading companies.</p>

            <div class="placement-stats-grid">
                <div class="stat-card">
                    <div class="number">95%</div>
                    <div class="label">Placement Rate</div>
                </div>
                <div class="stat-card">
                    <div class="number">INR 8 LPA</div>
                    <div class="label">Average Package</div>
                </div>
                <div class="stat-card">
                    <div class="number">INR 30 LPA</div>
                    <div class="label">Highest Package</div>
                </div>
                <div class="stat-card">
                    <div class="number">100+</div>
                    <div class="label">Companies Visited</div>
                </div>
            </div>

            <h3 class="section-title" style="font-size: 1.8em;">Our Top Recruiters</h3>
            <div class="recruiters-list">
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=TCS" alt="TCS"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=Infosys" alt="Infosys"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=Wipro" alt="Wipro"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=Capgemini" alt="Capgemini"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=Qualcomm" alt="Qualcomm"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=TI" alt="Texas Instruments"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=Intel" alt="Intel"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=Samsung" alt="Samsung"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=Nokia" alt="Nokia"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=Jio" alt="Jio"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=Google" alt="Google"></div>
                <div class="recruiter-logo"><img src="https://via.placeholder.com/150x80?text=Microsoft" alt="Microsoft"></div>
            </div>

            <h3 class="section-title" style="font-size: 1.8em; margin-top: 50px;">Alumni Success Stories</h3>
            <div class="announcement-item">
                <h3>Ms. Divya Sharma (Batch 2020) - Senior Engineer at Qualcomm</h3>
                <p>"The robust curriculum and hands-on experience at [Your College Name] ECE were instrumental in my career journey. The faculty support and research opportunities are truly world-class."</p>
            </div>
            <div class="announcement-item">
                <h3>Mr. Rohan Verma (Batch 2019) - Co-founder, IoT Innovations Inc.</h3>
                <p>"The entrepreneurial ecosystem and the strong foundation in IoT provided by the ECE department empowered me to pursue my startup dreams. I highly recommend it!"</p>
            </div>

            <p style="text-align: center; margin-top: 40px;">
                <a href="docs/placement_report.pdf" class="btn" download>Download Latest Placement Report</a>
            </p>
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
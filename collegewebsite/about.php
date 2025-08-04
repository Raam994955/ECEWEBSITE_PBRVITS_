<?php
// about.php - Public About Us Page

// No database connection needed here for now, as content is static.
// If you plan to make 'About Us' content dynamic from admin panel,
// then uncomment the following line:
// require_once 'db_connect.php';

// Fetch dynamic 'About Us' content from a database (if implemented)
// For example, if you had a table for 'static_pages' or 'about_content'
// $about_content = [];
// $sql_about = "SELECT title, content FROM about_content WHERE page_name = 'about_us' LIMIT 1";
// ... (database fetching logic) ...
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | PBR VITS ECE Department</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <img src="uploads/gallery/images/L LOGO.jpeg" alt="College Logo">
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
            <li><a href="about.php" class="active">About Us</a></li> 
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
        <section class="container">
            <h2 class="section-title">About the ECE Department</h2>
            <div class="about-content">
                <div class="about-text">
                    <img src="uploads/gallery/C LOGO.jpeg" alt="ECE Department Building">
                    <h2>PBR VITS</h2>
                    <h3>A place for learning, discovery, innovation, expression and development</h3>
                    <P>With the conviction that Education is the only weapon which can eradicate poverty, Dr Dodla Ramachandra Reddy established Visvodaya Educational Society in 1952 in Kavali. PBR Visvodaya Institute of Technology & Science was established under the aegis of Visvodaya Society in 1998 with an initial intake of 160 students in the Undergraduate courses. At present, the total sanctioned intake is 1710, comprising 1560 undergraduate seats in various disciplines, including Electronics and Communication Engineering, Computer Science & Engineering, CSE-Artificial Intelligence, CSE-Internet of Things, Artificial Intelligence and Machine Learning, Electronics and Electrical Engineering, Civil Engineering and Mechanical Engineering, 30 in two M.Tech Specializations and 120 in MBA.

PBR Visvodaya Institute of Technology & Science is awarded permanent affiliation by JNTUA, Anantapuramu. It had been accredited by NAAC with an A grade in 2015 for 5 years and B+ grade in 2021 for 5 years. The departments of ECE, CSE, EEE and ME had been accredited by NBA at the UG level for three years in 2010, recently the departments of EEE & ECE are accredited by NBA at the UG level for three years in 2024. The institution has been given 2(f) and 12(B) by the UGC in the year 2013. Recognizing the potential of the institution, the software giant TCS has accredited it in 2010 and KPIT Cummins, Pune has given its accreditation in 2013.

Believing that Faculty is the backbone of any educational institution, the institution has 306 teaching staff including 33 Professors, 19 Associate Professors and 254 Assistant Professors. Apart from direct academic activity, the teaching staff are involved in research activities as well as in consultancy works.</P>

The college is ISO 9001 – 2000 Certified academic institution. PBRVITS has been accorded recognition by the GHRDC, a testament to the institution's commitment to excellence. This distinction has been formally acknowledged through the publication of our ranking in the CSR Magazine, June 2023 edition. Notably, PBRVITS has secured the 9th position among all institutions in the state of Andhra Pradesh. PBRVITS has active Centers of Excellence by Virtusa and EPAM companies. The institute has forged strategic partnerships through MoUs with esteemed organizations like WIPRO. A significant milestone has been achieved by the Department of Computer Science and Engineering, with ten faculty members successfully completing a certification program on advanced technologies, conducted by WIPRO. This accomplishment demonstrates the department's commitment to faculty development and its pursuit of excellence in staying abreast of cutting-edge technologies. In pursuit of academic excellence, PBRVITS has also forged partnerships with esteemed academic institutions, including VIT-AP, Amaravati through the signing of MoUs. PBRVITS has Strategically designed class rooms, excellent Research & Development and incubation centers, Entrepreneurship Development Cell, State-of-the-art laboratories. Reputed corporate houses across the country visit our institute regularly for campus recruitment programs. The placement cell coordinates quite well with the corporate sector and provides well-developed infrastructure to facilitate the campus selection programs. Organizations like TCS, Mphasis, DXC Technologies, Wipro, CTS, Astra Microwave, Lumen, Virtusa, TIAA, Atos Syntel, KPIT, Infosys, Hidden Brains, Chetu Inc, Persistent Systems, HCL, Valuelabs, Tudip etc., are just a few of our regular recruiters
                    <p>The Department of Electronics & Communication Engineering at PBR Visvodaya Institute of Technology & Science stands as a beacon of innovation and academic excellence. Established in [Year, e.g., 1995], our department has consistently evolved to meet the dynamic challenges and opportunities in the field of ECE. We are committed to fostering a learning environment that encourages critical thinking, creativity, and hands-on practical experience.</p>
                    <p>Our curriculum is meticulously designed to cover fundamental concepts and advanced topics in areas such as digital signal processing, communication systems, VLSI design, embedded systems, microprocessors, and cutting-edge fields like IoT and Artificial Intelligence. We pride ourselves on having highly qualified faculty members who are not only dedicated educators but also active researchers, contributing significantly to their respective domains.</p>
                    <p>Beyond the classroom, students are encouraged to participate in various technical clubs, industry-sponsored projects, and national-level competitions, providing them with invaluable exposure and skill development. We believe in holistic development, preparing our graduates not just for successful careers but also for lifelong learning and leadership roles in the global technological landscape.</p>
                </div>
                
            </div>

            <div class="container" style="margin-top: 30px;">
                <h2 class="section-title">Vision & Mission</h2>
                <div class="vision-mission-grid">
                    <div class="vision-mission-card">
                        <h3>Vision</h3>
                        <p>To be a premier department globally recognized for excellence in Electronics and Communication Engineering education and research, producing ethical and innovative professionals who contribute to societal advancement.</p>
                    </div>
                    <div class="vision-mission-card">
                        <h3>Mission</h3>
                        <p>
                            <ul>
                                <li>To impart high-quality education in ECE through a rigorous and updated curriculum.</li>
                                <li>To foster a research-oriented environment that encourages innovation and addresses real-world problems.</li>
                                <li>To develop professional skills and ethical values among students, preparing them for diverse career paths.</li>
                                <li>To establish strong industry-academia collaborations for enhanced learning and research opportunities.</li>
                            </ul>
                        </p>
                    </div>
                </div>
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
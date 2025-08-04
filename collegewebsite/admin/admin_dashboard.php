<?php
// admin/admin_dashboard.php

session_start(); // Start the session

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: admin_login.php"); // Redirect back to PHP login
    exit;
}

// Optional: Check user role if you have different levels of admin
if($_SESSION["role"] !== "admin"){
    echo "You do not have permission to view this page.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | PBR VITS</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <img src="uploads/gallery/L LOGO.jpeg" alt="College Logo">
                <img src="uploads/gallery/L LOGO.jpeg" alt="College Logo">
                <img src="" alt="College Logo">
            </div>
            <h1> PBR VITS Admin Panel</h1>
            <p>Department of Electronics & Communication Engineering</p>
        </div>
    </header>

    <nav>
        <div class="nav-toggle" id="navToggle">
            <i class="fas fa-bars"></i>
        </div>
        <ul class="nav-links" id="navLinks">
            <li><a href="admin_dashboard.php" class="active">Dashboard</a></li>
            <li><a href="manage_announcements.php">Announcements</a></li>
            <li><a href="manage_events.php">Events</a></li>
            <li><a href="manage_gallery.php">Gallery</a></li>
            <li><a href="manage_faculty.php">Faculty</a></li>
            <li><a href="manage_admissions.php">Admissions</a></li>
            <li><a href="manage_users.php">Users</a></li>             <li><a href="../logout.php" style="background-color: #dc3545; border-radius: 5px;">Log Out</a></li>
        </ul>
    </nav>
    <main class="main-content">
        <section class="container">
            <h2 class="section-title">Admin Dashboard</h2>
            <p style="text-align: center; margin-bottom: 30px; color: #666;">Welcome, Admin! Manage your website content here.</p>

            <div class="admin-dashboard-grid">
                <div class="dashboard-card">
                    <div class="icon"><i class="fas fa-bullhorn"></i></div>
                    <h3>Announcements</h3>
                    <p>Add, edit, or delete departmental announcements.</p>
                    <a href="manage_announcements.php" class="btn">Manage</a>
                </div>

                <div class="dashboard-card">
                    <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                    <h3>Events</h3>
                    <p>Create, update, or remove upcoming and past events.</p>
                    <a href="manage_events.php" class="btn">Manage</a>
                </div>

                <div class="dashboard-card">
                    <div class="icon"><i class="fas fa-images"></i></div>
                    <h3>Gallery</h3>
                    <p>Upload new photos and manage existing gallery items.</p>
                    <a href="manage_gallery.php" class="btn">Manage</a>
                </div>

                <div class="dashboard-card">
                    <div class="icon"><i class="fas fa-users-cog"></i></div>
                    <h3>Faculty Profiles</h3>
                    <p>Update faculty information, research interests, and publications.</p>
                    <a href="manage_faculty.php" class="btn">Manage</a> </div>

                <div class="dashboard-card">
                    <div class="icon"><i class="fas fa-graduation-cap"></i></div>
                    <h3>Admissions Info</h3>
                    <p>Update eligibility criteria, important dates, and application links.</p>
                    <a href="manage_admissions.php" class="btn">Manage</a> </div>

                <div class="dashboard-card">
                    <div class="icon"><i class="fas fa-user-shield"></i></div> <h3>Manage Users</h3>
                    <p>Add, edit, or delete user accounts and manage roles.</p>
                    <a href="manage_users.php" class="btn">Manage</a>         </div>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 PBR VITS STUDENT R23 319 (RAMINENI RAJESH). All Rights Reserved. | Designed for Excellence in ECE.</p>
    </footer>
    <script src="../js/script.js"></script>
</body>
</html>
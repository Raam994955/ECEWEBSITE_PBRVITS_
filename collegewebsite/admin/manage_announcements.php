<?php
// admin/manage_announcements.php

session_start(); // Start the session for security

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: admin_login.php"); // Redirect to PHP login
    exit;
}

// Include database connection file
require_once '../db_connect.php'; // Path from admin/ to db_connect.php in root

// Initialize message variable
$message = "";
$message_type = "";

// Process form submission when announcement is added
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);
    $published_date = trim($_POST["published_date"]);

    // Basic validation
    if (empty($title) || empty($content) || empty($published_date)) {
        $message = "Please fill all required fields.";
        $message_type = "error";
    } else {
        // Prepare an insert statement
        $sql_insert = "INSERT INTO announcements (title, content, published_date) VALUES (?, ?, ?)";

        if ($stmt_insert = mysqli_prepare($conn, $sql_insert)) {
            mysqli_stmt_bind_param($stmt_insert, "sss", $param_title, $param_content, $param_published_date);

            // Set parameters
            $param_title = $title;
            $param_content = $content;
            $param_published_date = $published_date;

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt_insert)) {
                $message = "Announcement added successfully!";
                $message_type = "success";
                // Redirect to avoid form resubmission and refresh the list
                header("location: manage_announcements.php?status=success");
                exit();
            } else {
                $message = "ERROR: Could not add announcement. " . mysqli_error($conn);
                $message_type = "error";
            }

            // Close statement
            mysqli_stmt_close($stmt_insert);
        } else {
             $message = "ERROR: Could not prepare statement. " . mysqli_error($conn);
             $message_type = "error";
        }
    }
}

// Fetch announcements from the database to display the list
$announcements = [];
$sql_select = "SELECT id, title, content, published_date, created_at FROM announcements ORDER BY published_date DESC";
if ($result = mysqli_query($conn, $sql_select)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $announcements[] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    $message = "ERROR: Could not fetch announcements. " . mysqli_error($conn);
    $message_type = "error";
}

// Close connection after all database operations are done
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Announcements | Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Add some specific styles for messages */
        .message-success {
            color: green;
            background-color: #e6ffe6;
            border: 1px solid green;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .message-error {
            color: red;
            background-color: #ffe6e6;
            border: 1px solid red;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <img src="uploads/gallery/L LOGO.jpeg" alt="College Logo">
            </div>
            <h1>PBR VITS Admin Panel</h1>
            <p>Department of Electronics & Communication Engineering</p>
        </div>
    </header>

    <nav>
        <div class="nav-toggle" id="navToggle">
            <i class="fas fa-bars"></i>
        </div>
        <ul class="nav-links" id="navLinks">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="manage_announcements.php" class="active">Announcements</a></li>
            <li><a href="manage_events.php">Events</a></li>
            <li><a href="manage_gallery.php">Gallery</a></li>
            <li><a href="#">Faculty</a></li>
            <li><a href="#">Admissions</a></li>
            <li><a href="../logout.php" style="background-color: #dc3545; border-radius: 5px;">Log Out</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <section class="container">
            <div class="admin-section-header">
                <h2>Manage Announcements</h2>
                <a href="#add-new-announcement-form" class="add-new-btn"><i class="fas fa-plus-circle"></i> Add New</a>
            </div>

            <p style="text-align: center; margin-bottom: 30px; color: #666;">Add, edit, or delete departmental announcements.</p>

            <?php if (!empty($message)) : ?>
                <p class="message-<?php echo $message_type; ?>"><?php echo $message; ?></p>
            <?php endif; ?>

            <h3>Existing Announcements</h3>
            <?php if (empty($announcements)) : ?>
                <p style="text-align: center; color: #777;">No announcements found. Add one!</p>
            <?php else : ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Published Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($announcements as $announcement) : ?>
                        <tr>
                            <td><?php echo $announcement['id']; ?></td>
                            <td><?php echo htmlspecialchars($announcement['title']); ?></td>
                            <td><?php echo $announcement['published_date']; ?></td>
                            <td class="actions">
                                <a href="edit_announcement.php?id=<?php echo $announcement['id']; ?>" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="delete_announcement.php?id=<?php echo $announcement['id']; ?>" title="Delete" style="color: #dc3545;" onclick="return confirm('Are you sure you want to delete this announcement?');"><i class="fas fa-trash-alt"></i> Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <hr style="margin: 50px 0; border: 0; border-top: 1px dashed #ddd;">

            <h3 class="section-title" id="add-new-announcement-form">Add New Announcement</h3>
            <div class="container" style="background-color: #f9f9f9;">
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="admin-form">
                    <div class="form-group">
                        <label for="title">Announcement Title</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="content">Content</label>
                        <textarea id="content" name="content" rows="8" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="published_date">Published Date</label>
                        <input type="date" id="published_date" name="published_date" required>
                    </div>
                    <button type="submit" class="admin-form-btn">Add Announcement</button>
                </form>
            </div>

        </section>
    </main>
    <footer>
        <p>&copy; 2025 PBR VITS STUDENT R23 319 (RAMINENI RAJESH). All Rights Reserved. | Designed for Excellence in ECE.</p>
    </footer>
    <script src="../js/script.js"></script>
</body>
</html>
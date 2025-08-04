<?php
// admin/manage_admissions.php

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

// Process form submission when admission info is added
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_admission_btn'])) {
    $program_level = trim($_POST["program_level"]);
    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);
    $link_text = trim($_POST["link_text"]);
    $link_url = trim($_POST["link_url"]);
    $display_order = (int)$_POST["display_order"];

    // Basic validation
    if (empty($program_level) || empty($title) || empty($content)) {
        $message = "Please fill all required fields (Program Level, Title, Content).";
        $message_type = "error";
    } else {
        // Prepare an insert statement
        $sql_insert = "INSERT INTO admissions (program_level, title, content, link_text, link_url, display_order) VALUES (?, ?, ?, ?, ?, ?)";

        if ($stmt_insert = mysqli_prepare($conn, $sql_insert)) {
            mysqli_stmt_bind_param($stmt_insert, "sssssi", $param_program_level, $param_title, $param_content, $param_link_text, $param_link_url, $param_display_order);

            // Set parameters
            $param_program_level = $program_level;
            $param_title = $title;
            $param_content = $content;
            $param_link_text = $link_text;
            $param_link_url = $link_url;
            $param_display_order = $display_order;

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt_insert)) {
                $message = "Admission info added successfully!";
                $message_type = "success";
                header("location: manage_admissions.php?status=success");
                exit();
            } else {
                $message = "ERROR: Could not add admission info. " . mysqli_error($conn);
                $message_type = "error";
            }
            mysqli_stmt_close($stmt_insert);
        } else {
             $message = "ERROR: Could not prepare statement. " . mysqli_error($conn);
             $message_type = "error";
        }
    }
}

// Fetch admissions info from the database to display the list
$admissions_info = [];
$sql_select = "SELECT id, program_level, title, content, link_text, link_url, display_order FROM admissions ORDER BY program_level ASC, display_order ASC";
if ($result = mysqli_query($conn, $sql_select)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $admissions_info[] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    $message = "ERROR: Could not fetch admissions info. " . mysqli_error($conn);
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
    <title>Manage Admissions | Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .message-success { color: green; background-color: #e6ffe6; border: 1px solid green; padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
        .message-error { color: red; background-color: #ffe6e6; border: 1px solid red; padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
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
            <li><a href="manage_announcements.php">Announcements</a></li>
            <li><a href="manage_events.php">Events</a></li>
            <li><a href="manage_gallery.php">Gallery</a></li>
            <li><a href="manage_faculty.php">Faculty</a></li>
            <li><a href="manage_admissions.php" class="active">Admissions</a></li>
            <li><a href="manage_users.php">Users</a></li>
            <li><a href="../logout.php" style="background-color: #dc3545; border-radius: 5px;">Log Out</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <section class="container">
            <div class="admin-section-header">
                <h2>Manage Admissions Info</h2>
                <a href="#add-new-admissions-form" class="add-new-btn"><i class="fas fa-plus-circle"></i> Add New Info</a>
            </div>

            <p style="text-align: center; margin-bottom: 30px; color: #666;">Add, edit, or delete admission-related information.</p>

            <?php if (!empty($message)) : ?>
                <p class="message-<?php echo $message_type; ?>"><?php echo $message; ?></p>
            <?php endif; ?>

            <h3>Existing Admissions Information</h3>
            <?php if (empty($admissions_info)) : ?>
                <p style="text-align: center; color: #777;">No admissions information found. Add some!</p>
            <?php else : ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Program Level</th>
                            <th>Title</th>
                            <th>Content Snippet</th>
                            <th>Link</th>
                            <th>Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admissions_info as $info) : ?>
                        <tr>
                            <td><?php echo $info['id']; ?></td>
                            <td><?php echo htmlspecialchars($info['program_level']); ?></td>
                            <td><?php echo htmlspecialchars($info['title']); ?></td>
                            <td><?php echo htmlspecialchars(substr($info['content'], 0, 70)); ?>...</td>
                            <td>
                                <?php if (!empty($info['link_url'])) : ?>
                                    <a href="<?php echo htmlspecialchars($info['link_url']); ?>" target="_blank"><?php echo htmlspecialchars($info['link_text'] ?: 'Link'); ?></a>
                                <?php else : ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td><?php echo $info['display_order']; ?></td>
                            <td class="actions">
                                <a href="edit_admission.php?id=<?php echo $info['id']; ?>" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="delete_admission.php?id=<?php echo $info['id']; ?>" title="Delete" style="color: #dc3545;" onclick="return confirm('Are you sure you want to delete this admission info?');"><i class="fas fa-trash-alt"></i> Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <hr style="margin: 50px 0; border: 0; border-top: 1px dashed #ddd;">

            <h3 class="section-title" id="add-new-admissions-form">Add New Admissions Info</h3>
            <div class="container" style="background-color: #f9f9f9;">
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="admin-form">
                    <div class="form-group">
                        <label for="program_level">Program Level / Category</label>
                        <select id="program_level" name="program_level" required>
                            <option value="">Select Category</option>
                            <option value="B.Tech">B.Tech</option>
                            <option value="M.Tech">M.Tech</option>
                            <option value="Ph.D">Ph.D</option>
                            <option value="Diploma">Diploma</option>
                            <option value="General Info">General Info</option>
                            <option value="Important Dates">Important Dates</option>
                            <option value="Application Process">Application Process</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="title">Title (e.g., "Eligibility Criteria", "Application Deadlines")</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="content">Content / Description</label>
                        <textarea id="content" name="content" rows="6" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="link_text">Link Text (Optional, e.g., "Apply Now")</label>
                        <input type="text" id="link_text" name="link_text">
                    </div>
                    <div class="form-group">
                        <label for="link_url">Link URL (Optional, e.g., "https://admissions.college.edu")</label>
                        <input type="url" id="link_url" name="link_url">
                    </div>
                    <div class="form-group">
                        <label for="display_order">Display Order (Lower number appears first)</label>
                        <input type="number" id="display_order" name="display_order" value="0" min="0">
                    </div>
                    <button type="submit" name="add_admission_btn" class="admin-form-btn">Add Admissions Info</button>
                </form>
            </div>

        </section>
    </main>
    <footer>
        <p>© 2025 PBR VITS STUDENT R23 319 (RAMINENI RAJESH). All Rights Reserved. | Designed for Excellence in ECE.</p>
       
    </footer>
    <script src="../js/script.js"></script>
</body>
</html>
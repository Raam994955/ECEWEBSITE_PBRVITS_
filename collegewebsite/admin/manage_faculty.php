<?php
// admin/manage_faculty.php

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

// Define upload directory for faculty images (optional)
$upload_dir = '../uploads/faculty/'; // Relative path from manage_faculty.php to uploads/faculty/

// Process form submission when faculty is added
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_faculty_btn'])) {
    $name = trim($_POST["name"]);
    $designation = trim($_POST["designation"]);
    $qualification = trim($_POST["qualification"]);
    $research_interests = trim($_POST["research_interests"]);
    $email = trim($_POST["email"]);

    // Basic validation
    if (empty($name) || empty($designation) || empty($email)) {
        $message = "Please fill all required fields (Name, Designation, Email).";
        $message_type = "error";
    } else {
        // Handle profile image upload (optional)
        $profile_image = ""; // This will store the filename if uploaded
        if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] == 0) {
            $allowed_types = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "png" => "image/png");
            $filename = $_FILES["profile_image"]["name"];
            $filetype = $_FILES["profile_image"]["type"];
            $filesize = $_FILES["profile_image"]["size"];
            $ext = pathinfo($filename, PATHINFO_EXTENSION);

            // Basic file validation
            if (!array_key_exists($ext, $allowed_types) || !in_array($filetype, $allowed_types) || ($filesize > 5 * 1024 * 1024)) { // Max 5MB
                $message = "Error: Invalid image file or size (Max 5MB, JPG/PNG only).";
                $message_type = "error";
            } else {
                // Generate a unique filename to prevent overwriting and enhance security
                $new_filename = uniqid('prof_', true) . '.' . $ext;
                $destination_path = $upload_dir . $new_filename;

                // Create the uploads/faculty directory if it doesn't exist
                if (!is_dir($upload_dir)) {
                    // mkdir will attempt to create the full path recursively
                    if (!mkdir($upload_dir, 0777, true)) {
                        $message = "Error: Could not create upload directory. Check permissions.";
                        $message_type = "error";
                    }
                }

                // Attempt to upload file if directory creation was successful or already exists
                if ($message_type == "" && move_uploaded_file($_FILES["profile_image"]["tmp_name"], $destination_path)) {
                    $profile_image = $new_filename; // Store the new unique filename
                } else if ($message_type == "") {
                    // Catch move_uploaded_file failure if no other error was set
                    $message = "Error: There was a problem moving the uploaded file.";
                    $message_type = "error";
                }
            }
        } else if ($_FILES["profile_image"]["error"] != UPLOAD_ERR_NO_FILE && $_FILES["profile_image"]["error"] != 0 && $message_type == "") {
            // Handle other general upload errors (e.g., UPLOAD_ERR_INI_SIZE)
            $message = "Error: File upload failed with error code " . $_FILES["profile_image"]["error"];
            $message_type = "error";
        }

        // Only proceed to DB if no file upload error occurred and form validation is okay
        if ($message_type == "") {
            // Prepare an insert statement
            $sql_insert = "INSERT INTO faculty (name, designation, qualification, research_interests, email, profile_image) VALUES (?, ?, ?, ?, ?, ?)";

            if ($stmt_insert = mysqli_prepare($conn, $sql_insert)) {
                mysqli_stmt_bind_param($stmt_insert, "ssssss", $param_name, $param_designation, $param_qualification, $param_research_interests, $param_email, $param_profile_image);

                // Set parameters
                $param_name = $name;
                $param_designation = $designation;
                $param_qualification = $qualification;
                $param_research_interests = $research_interests;
                $param_email = $email;
                $param_profile_image = $profile_image; // This will be empty string if no file was uploaded or if upload failed

                // Attempt to execute the prepared statement
                if (mysqli_stmt_execute($stmt_insert)) {
                    $message = "Faculty added successfully!";
                    $message_type = "success";
                    header("location: manage_faculty.php?status=success");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) { // Duplicate entry error for UNIQUE email
                        $message = "ERROR: Email address already exists. Please use a unique email.";
                    } else {
                        $message = "ERROR: Could not add faculty. " . mysqli_error($conn);
                    }
                    $message_type = "error";
                    // If DB insert fails, delete the uploaded file if it was moved
                    if (!empty($profile_image) && file_exists($destination_path)) {
                        unlink($destination_path); // Clean up the uploaded file
                    }
                }
                mysqli_stmt_close($stmt_insert);
            } else {
                 $message = "ERROR: Could not prepare statement. " . mysqli_error($conn);
                 $message_type = "error";
            }
        }
    }
} // THIS IS THE CORRECT CLOSING BRACE FOR THE MAIN $_SERVER["REQUEST_METHOD"] == "POST" block

// Check for status messages from redirect (from successful POST or other operations)
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        $message = "Operation completed successfully!";
        $message_type = "success";
    } else if ($_GET['status'] == 'error') {
        $message = "An error occurred during the operation.";
        $message_type = "error";
    }
}


// Fetch faculty from the database to display the list (re-fetch after potential add)
$faculty_members = [];
$sql_select = "SELECT id, name, designation, qualification, research_interests, email, profile_image FROM faculty ORDER BY name ASC";
if ($result = mysqli_query($conn, $sql_select)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $faculty_members[] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    // Only set error message if no other error message is present
    if (empty($message)) { // Prevents overwriting a message set by POST or GET status
        $message = "ERROR: Could not fetch faculty members from database. " . mysqli_error($conn);
        $message_type = "error";
    }
}

// Close connection after all database operations are done
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Faculty | Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .message-success { color: green; background-color: #e6ffe6; border: 1px solid green; padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
        .message-error { color: red; background-color: #ffe6e6; border: 1px solid red; padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
        .admin-table img { max-width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin: 0 auto; display: block; }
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
            <li><a href="manage_faculty.php" class="active">Faculty</a></li>
            <li><a href="manage_admissions.php">Admissions</a></li>
            <li><a href="manage_users.php">Users</a></li>
            <li><a href="../logout.php" style="background-color: #dc3545; border-radius: 5px;">Log Out</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <section class="container">
            <div class="admin-section-header">
                <h2>Manage Faculty Profiles</h2>
                <a href="#add-new-faculty-form" class="add-new-btn"><i class="fas fa-plus-circle"></i> Add New Faculty</a>
            </div>

            <p style="text-align: center; margin-bottom: 30px; color: #666;">Add, edit, or delete faculty members.</p>

            <?php if (!empty($message)) : ?>
                <p class="message-<?php echo $message_type; ?>"><?php echo $message; ?></p>
            <?php endif; ?>

            <h3>Existing Faculty Members</h3>
            <?php if (empty($faculty_members)) : ?>
                <p style="text-align: center; color: #777;">No faculty members found. Add one!</p>
            <?php else : ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($faculty_members as $faculty) : ?>
                        <tr>
                            <td><?php echo $faculty['id']; ?></td>
                            <td>
                                <?php if (!empty($faculty['profile_image'])) : ?>
                                    <img src="<?php echo htmlspecialchars($upload_dir . $faculty['profile_image']); ?>" alt="<?php echo htmlspecialchars($faculty['name']); ?> Profile">
                                <?php else : ?>
                                    <img src="../images/placeholder_profile.png" alt="No Image">
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($faculty['name']); ?></td>
                            <td><?php echo htmlspecialchars($faculty['designation']); ?></td>
                            <td><?php echo htmlspecialchars($faculty['email']); ?></td>
                            <td class="actions">
                                <a href="edit_faculty.php?id=<?php echo $faculty['id']; ?>" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="delete_faculty.php?id=<?php echo $faculty['id']; ?>" title="Delete" style="color: #dc3545;" onclick="return confirm('Are you sure you want to delete this faculty member?');"><i class="fas fa-trash-alt"></i> Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <hr style="margin: 50px 0; border: 0; border-top: 1px dashed #ddd;">

            <h3 class="section-title" id="add-new-faculty-form">Add New Faculty Member</h3>
            <div class="container" style="background-color: #f9f9f9;">
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data" class="admin-form">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="designation">Designation</label>
                        <input type="text" id="designation" name="designation" required>
                    </div>
                    <div class="form-group">
                        <label for="qualification">Qualification (Optional)</label>
                        <input type="text" id="qualification" name="qualification">
                    </div>
                    <div class="form-group">
                        <label for="research_interests">Research Interests (Optional)</label>
                        <textarea id="research_interests" name="research_interests" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="profile_image">Profile Image (Max 5MB, JPG/PNG only)</label>
                        <input type="file" id="profile_image" name="profile_image" accept="image/jpeg,image/png,image/jpg">
                    </div>
                    <button type="submit" name="add_faculty_btn" class="admin-form-btn">Add Faculty</button>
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
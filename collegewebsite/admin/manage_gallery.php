<?php
// admin/manage_gallery.php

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

// Define upload directory (relative path from manage_gallery.php to uploads/gallery/)
$upload_dir = '../uploads/gallery/';

// Process form submission when image is uploaded
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['upload_image_btn'])) {
    $caption = trim($_POST["caption"]);
    $upload_date = trim($_POST["upload_date"]);

    // Handle file upload
    if (isset($_FILES["image_file"]) && $_FILES["image_file"]["error"] == 0) {
        $allowed_types = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
        $filename = $_FILES["image_file"]["name"];
        $filetype = $_FILES["image_file"]["type"];
        $filesize = $_FILES["image_file"]["size"];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        // Verify file extension and MIME type
        if (!array_key_exists($ext, $allowed_types) || !in_array($filetype, $allowed_types)) {
            $message = "Error: Please select a valid image format (JPG, JPEG, GIF, PNG).";
            $message_type = "error";
        }
        // Verify file size - 5MB maximum
        $maxsize = 5 * 1024 * 1024;
        if ($filesize > $maxsize) {
            $message = "Error: File size is larger than 5MB.";
            $message_type = "error";
        }

        // Only proceed if no error has been set so far
        if ($message_type == "") {
            // Generate a unique filename to prevent overwriting and enhance security
            $new_filename = uniqid('img_', true) . '.' . $ext;
            $destination_path = $upload_dir . $new_filename;

            // Create the uploads/gallery directory if it doesn't exist
            if (!is_dir($upload_dir)) {
                if (!mkdir($upload_dir, 0777, true)) { // Create recursively with full permissions
                    $message = "Error: Could not create upload directory. Check folder permissions.";
                    $message_type = "error";
                }
            }

            // Attempt to upload file if directory exists/created and no other errors
            if ($message_type == "" && move_uploaded_file($_FILES["image_file"]["tmp_name"], $destination_path)) {
                // Insert file info into database
                $sql_insert = "INSERT INTO gallery_images (filename, caption, upload_date) VALUES (?, ?, ?)";
                if ($stmt_insert = mysqli_prepare($conn, $sql_insert)) {
                    mysqli_stmt_bind_param($stmt_insert, "sss", $param_filename, $param_caption, $param_upload_date);
                    $param_filename = $new_filename;
                    $param_caption = $caption;
                    $param_upload_date = $upload_date;

                    if (mysqli_stmt_execute($stmt_insert)) {
                        $message = "Image uploaded and added to gallery successfully!";
                        $message_type = "success";
                        header("location: manage_gallery.php?status=success"); // Redirect to avoid form resubmission
                        exit();
                    } else {
                        // If DB insert fails, delete the uploaded file from server
                        unlink($destination_path);
                        $message = "ERROR: Could not add image to database. " . mysqli_error($conn);
                        $message_type = "error";
                    }
                    mysqli_stmt_close($stmt_insert);
                } else {
                    $message = "ERROR: Could not prepare database statement. " . mysqli_error($conn);
                    $message_type = "error";
                }
            } else if ($message_type == "") { // This else if catches move_uploaded_file failure if no other error
                $message = "Error: There was a problem moving the uploaded file.";
                $message_type = "error";
            }
        }
    } else if ($_FILES["image_file"]["error"] != UPLOAD_ERR_NO_FILE && $_FILES["image_file"]["error"] != 0 && $message_type == "") {
        // Handle other general upload errors (e.g., UPLOAD_ERR_INI_SIZE)
        $message = "Error: File upload failed with error code " . $_FILES["image_file"]["error"];
        $message_type = "error";
    }
}

// Check for status messages from redirect
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        $message = "Operation completed successfully!";
        $message_type = "success";
    } else if ($_GET['status'] == 'error') {
        $message = "An error occurred during the operation.";
        $message_type = "error";
    }
}


// Fetch gallery images from the database to display the list (re-fetch after potential add)
$gallery_images = [];
$sql_select = "SELECT id, filename, caption, upload_date FROM gallery_images ORDER BY upload_date DESC";
if ($result = mysqli_query($conn, $sql_select)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $gallery_images[] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    // Only set error message if no other error message is present
    if (empty($message)) { // Prevents overwriting a message set by POST or GET status
        $message = "ERROR: Could not fetch gallery images. " . mysqli_error($conn);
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
    <title>Manage Gallery | Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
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
        .admin-table img {
            max-width: 100px;
            height: auto;
            display: block;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <img src="uploads/gallery/L LOGO.jpeg" alt="College Logo">
            </div>
            <h1> PBR VITS  Admin Panel</h1>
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
            <li><a href="manage_gallery.php" class="active">Gallery</a></li>
            <li><a href="manage_faculty.php">Faculty</a></li>
            <li><a href="manage_admissions.php">Admissions</a></li>
            <li><a href="manage_users.php">Users</a></li>
            <li><a href="../logout.php" style="background-color: #dc3545; border-radius: 5px;">Log Out</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <section class="container">
            <div class="admin-section-header">
                <h2>Manage Gallery</h2>
                <a href="#add-new-image-form" class="add-new-btn"><i class="fas fa-plus-circle"></i> Add New Image</a>
            </div>

            <p style="text-align: center; margin-bottom: 30px; color: #666;">Upload new images and manage existing ones in the public gallery.</p>

            <?php if (!empty($message)) : ?>
                <p class="message-<?php echo $message_type; ?>"><?php echo $message; ?></p>
            <?php endif; ?>

            <h3>Existing Gallery Images</h3>
            <?php if (empty($gallery_images)) : ?>
                <p style="text-align: center; color: #777;">No images found in the gallery. Add one!</p>
            <?php else : ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Caption</th>
                            <th>Upload Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($gallery_images as $image) : ?>
                        <tr>
                            <td><?php echo $image['id']; ?></td>
                            <td><img src="<?php echo htmlspecialchars($upload_dir . $image['filename']); ?>" alt="<?php echo htmlspecialchars($image['caption']); ?>"></td>
                            <td><?php echo htmlspecialchars($image['caption']); ?></td>
                            <td><?php echo $image['upload_date']; ?></td>
                            <td class="actions">
                                <a href="edit_gallery_image.php?id=<?php echo $image['id']; ?>" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="delete_gallery_image.php?id=<?php echo $image['id']; ?>" title="Delete" style="color: #dc3545;" onclick="return confirm('Are you sure you want to delete this image?');"><i class="fas fa-trash-alt"></i> Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <hr style="margin: 50px 0; border: 0; border-top: 1px dashed #ddd;">

            <h3 class="section-title" id="add-new-image-form">Add New Image to Gallery</h3>
            <div class="container" style="background-color: #f9f9f9;">
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data" class="admin-form">
                    <div class="form-group">
                        <label for="image_file">Upload Image</label>
                        <input type="file" id="image_file" name="image_file" accept="image/*" required>
                    </div>
                    <div class="form-group">
                        <label for="caption">Image Caption (Optional)</label>
                        <textarea id="caption" name="caption" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="upload_date">Upload Date</label>
                        <input type="date" id="upload_date" name="upload_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <button type="submit" name="upload_image_btn" class="admin-form-btn">Add Image</button>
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
<?php
// admin/manage_users.php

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

// Process form submission when a new user is added
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_user_btn'])) {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $role = trim($_POST["role"]);

    // Basic validation
    if (empty($username) || empty($password) || empty($role)) {
        $message = "Please fill all required fields.";
        $message_type = "error";
    } else {
        // Hash the password for security (VERY IMPORTANT for real apps)
        // For now, using plain text as per your current DB setup (password_verify in login_process.php)
        // In a real app, use: $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $hashed_password_to_store = $password;

        // Prepare an insert statement
        $sql_insert = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";

        if ($stmt_insert = mysqli_prepare($conn, $sql_insert)) {
            mysqli_stmt_bind_param($stmt_insert, "sss", $param_username, $param_password, $param_role);

            // Set parameters
            $param_username = $username;
            $param_password = $hashed_password_to_store;
            $param_role = $role;

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt_insert)) {
                $message = "User added successfully!";
                $message_type = "success";
                header("location: manage_users.php?status=success");
                exit();
            } else {
                if (mysqli_errno($conn) == 1062) { // Duplicate entry error for UNIQUE username
                    $message = "ERROR: Username '" . htmlspecialchars($username) . "' already exists. Please choose a different username.";
                } else {
                    $message = "ERROR: Could not add user. " . mysqli_error($conn);
                }
                $message_type = "error";
            }
            mysqli_stmt_close($stmt_insert);
        } else {
             $message = "ERROR: Could not prepare statement. " . mysqli_error($conn);
             $message_type = "error";
        }
    }
}

// Fetch users from the database to display the list
$users = [];
$sql_select = "SELECT id, username, role FROM users ORDER BY username ASC"; // Do NOT fetch password_hash here
if ($result = mysqli_query($conn, $sql_select)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    $message = "ERROR: Could not fetch users. " . mysqli_error($conn);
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
    <title>Manage Users | Admin Panel</title>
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
            <h1> PBR VITS Admin Panel</h1>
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
            <li><a href="manage_admissions.php">Admissions</a></li>
            <li><a href="manage_users.php" class="active">Users</a></li> <li><a href="../logout.php" style="background-color: #dc3545; border-radius: 5px;">Log Out</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <section class="container">
            <div class="admin-section-header">
                <h2>Manage Users</h2>
                <a href="#add-new-user-form" class="add-new-btn"><i class="fas fa-plus-circle"></i> Add New User</a>
            </div>

            <p style="text-align: center; margin-bottom: 30px; color: #666;">Add, edit, or delete user accounts (e.g., other admins, staff).</p>

            <?php if (!empty($message)) : ?>
                <p class="message-<?php echo $message_type; ?>"><?php echo $message; ?></p>
            <?php endif; ?>

            <h3>Existing Users</h3>
            <?php if (empty($users)) : ?>
                <p style="text-align: center; color: #777;">No users found.</p>
            <?php else : ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user) : ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['role']); ?></td>
                            <td class="actions">
                                <a href="edit_user.php?id=<?php echo $user['id']; ?>" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                <?php if ($user['username'] !== 'HOD') : // Prevent deleting the primary HOD account ?>
                                    <a href="delete_user.php?id=<?php echo $user['id']; ?>" title="Delete" style="color: #dc3545;" onclick="return confirm('Are you sure you want to delete this user?');"><i class="fas fa-trash-alt"></i> Delete</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <hr style="margin: 50px 0; border: 0; border-top: 1px dashed #ddd;">

            <h3 class="section-title" id="add-new-user-form">Add New User</h3>
            <div class="container" style="background-color: #f9f9f9;">
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="admin-form">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="admin">Admin</option>
                            <option value="faculty">Faculty</option>
                            <option value="staff">Staff</option>
                            <option value="student">Student</option>
                        </select>
                    </div>
                    <button type="submit" name="add_user_btn" class="admin-form-btn">Add User</button>
                </form>
            </div>

        </section>
    </main>
    <footer>
        <p>&copy; 2025 PBR VITS STUDENT R23 319 (RAMINENI RAJESH). All Rights Reserved. | Designed for Excellence in ECE..</p>
    </footer>
    <script src="../js/script.js"></script>
</body>
</html>
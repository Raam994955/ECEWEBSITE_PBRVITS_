<?php
// login_process.php

// Start the session (important for storing login status)
session_start();

// Include database connection file (correct path as db_connect.php is also in root)
require_once 'db_connect.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Prepare a select statement
    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind parameters to the prepared statement
        mysqli_stmt_bind_param($stmt, "s", $param_username);

        // Set parameters
        $param_username = $username;

        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);

            // Check if username exists, if yes then verify password
            if (mysqli_stmt_num_rows($stmt) == 1) {
                // Bind result variables
                mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $role);
                if (mysqli_stmt_fetch($stmt)) {
                    // IMPORTANT: In a real application, you'd use password_verify($password, $hashed_password)
                    // For now, simple string comparison as we stored plain password in DB
                    if ($password === $hashed_password) {
                        // Password is correct, start a new session
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["username"] = $username;
                        $_SESSION["role"] = $role; // Store user role

                        // Redirect to admin dashboard page (correct path from root)
                        header("location: admin/admin_dashboard.php");
                    } else {
                        // Password is not valid
                        $_SESSION['login_error'] = "Invalid username or password.";
                        header("location: admin/admin_login.html");
                    }
                }
            } else {
                // Username doesn't exist
                $_SESSION['login_error'] = "Invalid username or password.";
                header("location: admin/admin_login.html");
            }
        } else {
            $_SESSION['login_error'] = "Oops! Something went wrong. Please try again later.";
            header("location: admin/admin_login.html");
        }

        // Close statement
        mysqli_stmt_close($stmt);
    }

    // Close connection
    mysqli_close($conn);
} else {
    // If accessed directly without POST request, redirect to login page
    header("location: admin/admin_login.html");
}
exit(); // Always call exit after header redirects
?>
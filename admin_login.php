<?php
session_start();
include 'connect.php'; // Make sure this file connects to your database

// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT user_id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    // Check if user exists
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $db_username, $db_password, $role);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $db_password)) {
            // Optional: restrict access to Admin/Police/Analyst roles only
            if (in_array($role, ['Admin', 'Police', 'Analyst'])) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $db_username;
                $_SESSION['role'] = $role;
                header("Location: dashboard.php");
                exit();
            } else {
                echo "<script>alert('Access denied: Not authorized for admin login.'); window.location.href='admin_login.html';</script>";
            }
        } else {
            echo "<script>alert('Invalid password.'); window.location.href='admin_login.html';</script>";
        }
    } else {
        echo "<script>alert('User not found.'); window.location.href='admin_login.html';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: admin_login.html");
    exit();
}
?>


<?php
session_start();
require 'db.php'; // connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, fname, role, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        // Save session data
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fname']   = $user['fname'];
        $_SESSION['role']    = $user['role'];

        // Redirect based on role
        if ($user['role'] === 'teacher') {
            header("Location: TeacherProfileView.php");
        } elseif ($user['role'] === 'student') {
            header("Location: StudentDashboard.php");
        } elseif ($user['role'] === 'admin') {
            header("Location: AdminDashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        echo "Invalid email or password.";
    }
}
?>
<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = $_POST['role']; // customer / driver

    if (empty($username) || empty($email) || empty($password)) {
        header("Location: login.php?error=empty");
        exit();
    }

    // Check if user exists
    $check = "SELECT id FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($check);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        header("Location: login.php?error=exists");
        exit();
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $sql = "INSERT INTO users (username, email, password, role)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);

    if ($stmt->execute()) {
        header("Location: login.php?success=registered");
        exit();
    } else {
        header("Location: login.php?error=failed");
        exit();
    }
}
?>

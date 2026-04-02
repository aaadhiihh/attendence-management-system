<?php
session_start();
require 'db.php';

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // In a beginner project, comparing plain text password. For real apps use password_verify()
    $sql = "SELECT * FROM teachers WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['teacher_id'] = $row['teacher_id'];
        $_SESSION['username'] = $row['username'];
        header("Location: dashboard.php");
    } else {
        header("Location: index.php?error=Invalid Username or Password");
    }
}
?>

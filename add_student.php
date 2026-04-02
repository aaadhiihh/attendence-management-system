<?php
session_start();
if(!isset($_SESSION['teacher_id'])) header("Location: index.php");
require 'db.php';

$message = "";

if(isset($_POST['add_student'])) {
    $name = trim($_POST['name']);
    $class = trim($_POST['class']);

    if(!empty($name) && !empty($class)) {
        $sql = "INSERT INTO students (name, class) VALUES ('$name', '$class')";
        if($conn->query($sql) === TRUE) {
            $message = "<p class='success'>Student added successfully!</p>";
        } else {
            $message = "<p class='error'>Error: " . $conn->error . "</p>";
        }
    } else {
        $message = "<p class='error'>All fields are required!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Add New Student</h2>
        
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_student.php">Add Student</a>
            <a href="mark_attendance.php">Mark Attendance</a>
            <a href="view_attendance.php">View Attendance</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>

        <?php echo $message; ?>

        <form action="" method="POST">
            <label>Student Name:</label>
            <input type="text" name="name" required placeholder="e.g., John Doe">
            
            <label>Class/Section:</label>
            <input type="text" name="class" required placeholder="e.g., Class 10A">
            
            <button type="submit" name="add_student">Save Student</button>
        </form>
    </div>
</body>
</html>

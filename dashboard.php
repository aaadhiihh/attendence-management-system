<?php
session_start();
if(!isset($_SESSION['teacher_id'])) {
    header("Location: index.php");
    exit();
}
require 'db.php';

// Get total students
$student_count_query = "SELECT COUNT(*) as total FROM students";
$student_res = $conn->query($student_count_query);
$total_students = $student_res->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_student.php">Add Student</a>
            <a href="mark_attendance.php">Mark Attendance</a>
            <a href="view_attendance.php">View Attendance</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>

        <div style="text-align: center; margin-top: 40px;">
            <h3>System Overview</h3>
            <p style="font-size: 18px; margin-top: 10px;">Total Registered Students: <strong><?php echo $total_students; ?></strong></p>
        </div>
    </div>
</body>
</html>

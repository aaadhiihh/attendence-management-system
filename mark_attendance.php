<?php
session_start();
if(!isset($_SESSION['teacher_id'])) header("Location: index.php");
require 'db.php';

$message = "";

if(isset($_POST['submit_attendance'])) {
    $date = $_POST['attendance_date'];
    
    // Check if attendance already marked for this date
    $check_query = "SELECT * FROM attendance WHERE attendance_date = '$date' LIMIT 1";
    $check_result = $conn->query($check_query);
    
    if($check_result->num_rows > 0) {
        $message = "<p class='error'>Attendance for $date has already been marked!</p>";
    } else {
        // Loop through all submitted attendances
        $success = true;
        foreach($_POST['status'] as $student_id => $status) {
            $sql = "INSERT INTO attendance (student_id, attendance_date, status) VALUES ('$student_id', '$date', '$status')";
            if(!$conn->query($sql)) $success = false;
        }
        
        if($success) {
            $message = "<p class='success'>Attendance marked successfully for $date!</p>";
        } else {
            $message = "<p class='error'>An error occurred while saving attendance.</p>";
        }
    }
}

// Fetch all students to display in the form
$students = $conn->query("SELECT * FROM students ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Mark Daily Attendance</h2>
        
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_student.php">Add Student</a>
            <a href="mark_attendance.php">Mark Attendance</a>
            <a href="view_attendance.php">View Attendance</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>

        <?php echo $message; ?>

        <form action="" method="POST">
            <label>Date:</label>
            <input type="date" name="attendance_date" value="<?php echo date('Y-m-d'); ?>" required max="<?php echo date('Y-m-d'); ?>">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($students->num_rows > 0): ?>
                        <?php while($row = $students->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['student_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['class']); ?></td>
                                <td>
                                    <input type="radio" name="status[<?php echo $row['student_id']; ?>]" value="Present" required> Present
                                    <input type="radio" name="status[<?php echo $row['student_id']; ?>]" value="Absent" required> Absent
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4">No students found. Please add a student first.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <button type="submit" name="submit_attendance" style="margin-top: 20px;">Submit Attendance</button>
        </form>
    </div>
</body>
</html>

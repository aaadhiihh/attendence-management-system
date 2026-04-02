<?php
session_start();
if(!isset($_SESSION['teacher_id'])) header("Location: index.php");
require 'db.php';

$filter_date = isset($_GET['date']) ? $_GET['date'] : '';

// Base query for attendance log
$log_query = "SELECT a.attendance_date, a.status, s.name, s.class 
              FROM attendance a 
              JOIN students s ON a.student_id = s.student_id ";

if($filter_date) {
    $log_query .= "WHERE a.attendance_date = '$filter_date' ";
}
$log_query .= "ORDER BY a.attendance_date DESC, s.name ASC";
$logs = $conn->query($log_query);

// Query for Bonus Feature: Attendance Percentage
// Calculation: (Total Presents / Total Days Marked) * 100
$percentage_query = "
    SELECT s.name, s.class, 
        COUNT(a.attendance_id) as total_days,
        SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_days
    FROM students s
    LEFT JOIN attendance a ON s.student_id = a.student_id
    GROUP BY s.student_id
";
$percentages = $conn->query($percentage_query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Attendance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Attendance Records</h2>
        
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_student.php">Add Student</a>
            <a href="mark_attendance.php">Mark Attendance</a>
            <a href="view_attendance.php">View Attendance</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>

        <h3>Attendance Percentage</h3>
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>Total Days</th>
                    <th>Present Days</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $percentages->fetch_assoc()): 
                    $total = $row['total_days'];
                    $present = $row['present_days'];
                    $percent = ($total > 0) ? round(($present / $total) * 100, 2) : 0;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['class']); ?></td>
                    <td><?php echo $total; ?></td>
                    <td><?php echo $present; ?></td>
                    <td><strong><?php echo $percent; ?>%</strong></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h3 style="margin-top:40px;">Daily Logs</h3>
        
        <form method="GET" style="flex-direction: row; align-items: center; justify-content: flex-end;">
            <label>Filter by Date:</label>
            <input type="date" name="date" value="<?php echo htmlspecialchars($filter_date); ?>">
            <button type="submit" style="padding: 10px; width: auto;">Filter</button>
            <?php if($filter_date): ?>
                <a href="view_attendance.php" style="text-decoration:none; color: #e74c3c; line-height: 40px;">Clear Filter</a>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if($logs->num_rows > 0): ?>
                    <?php while($row = $logs->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['attendance_date']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['class']); ?></td>
                        <td class="status-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">No records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
</body>
</html>

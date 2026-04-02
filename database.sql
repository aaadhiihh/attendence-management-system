-- Create Teachers Table (Admin)
CREATE TABLE teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Create Students Table
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    class VARCHAR(50) NOT NULL
);

-- Create Attendance Table
CREATE TABLE attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('Present', 'Absent') NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

-- Insert Sample Teacher Account
INSERT INTO teachers (username, password) VALUES ('admin', 'adminpassword');

-- Insert Sample Students
INSERT INTO students (name, class) VALUES 
('Alice Smith', 'Class 10A'),
('Bob Johnson', 'Class 10A'),
('Charlie Brown', 'Class 10A');

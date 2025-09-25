<?php
include 'config.php';

//Start of faculty table
$facultyTable = "CREATE TABLE IF NOT EXISTS faculty_details 
( faculty_id INT AUTO_INCREMENT PRIMARY KEY,
  user_name VARCHAR(50) NOT NULL,
  faculty_name VARCHAR(100) NOT NULL,
  password VARCHAR(50) NOT NULL
)";
 if ($conn->query($facultyTable) === TRUE) {
    echo "Table created successfully <br>";
 } else {
    echo "Error creating table: " . $conn->error. "<br>";
 };

 //End of faculty table

 //Start of department table
 $departmentTable ="CREATE TABLE IF NOT EXISTS department_details
 ( department_id INT AUTO_INCREMENT PRIMARY KEY,
   department_name VARCHAR(50) NOT NULL
 )";

 if ($conn->query($departmentTable) === TRUE) {
    echo "Department Table created successfully <br>";
 } else {
    echo "Error creating table: " . $conn->error. "<br>";
 };
//End of department table

//Start of section table

 $sectionTable ="CREATE TABLE IF NOT EXISTS section_details 
 ( section_id INT AUTO_INCREMENT PRIMARY KEY,
   section_name VARCHAR(50) NOT NULL,
   department_id INT(50) NOT NULL
 )";

 if($conn->query($sectionTable) === TRUE) {
    echo "Section Table created successfully <br>";
 } else {
    echo "Error creating table: " . $conn->error. "<br>";
 };
//End of section table

//Start of student table

$studentTable = "CREATE TABLE IF NOT EXISTS student_details 
( student_id INT AUTO_INCREMENT PRIMARY KEY,
  student_name VARCHAR(100) NOT NULL,
  department_id INT(50) NOT NULL,
  section_id INT(50) NOT NULL
)";

if ($conn->query($studentTable) === TRUE) {
    echo "Student Table created successfully <br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
};
//End of student table

//Start of attendance table
$attendanceTable = "CREATE TABLE IF NOT EXISTS attendance_details 
( attendance_id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT(50) NOT NULL,
  attendance_date DATE NOT NULL
)";

if ($conn->query($attendanceTable) ===  TRUE) {
    echo "Attendance Table created successfully <br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";  
};

//End of attendance table

$conn->close();
?>
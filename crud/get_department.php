<?php
require_once '../database/config.php';

//Set the header to indicate we're returning JSON data
header('Content-Type: application/json');

$result = $conn->query("SELECT department_id, department_name FROM department_details ORDER BY department_id DESC");

$department_details =[];

//check if there are any departments in the database
if ($result && $result->num_rows > 0) {
    while( $row = $result->fetch_assoc()) {
        $department_details[] = $row; // push each department into the array
    }
} else {
    //no departments found, return empty array
    $department_details =[]; 
}

echo json_encode($department_details);

$conn->close();
?>
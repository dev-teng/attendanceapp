<?php
require_once '../database/config.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['departmentName']) && !empty(trim($_POST['departmentName']))) {
        
        $departmentName = $conn->real_escape_string($_POST['departmentName']);
        // Check if departmentId was passed
        $departmentId = isset($_POST['departmentId']) ? $conn->real_escape_string($_POST['departmentId']) : null;

        $sql = "INSERT INTO department_details (department_id, department_name) VALUES ('$departmentId', '$departmentName')";

        if ($conn->query($sql) === TRUE) {
            echo json_encode([
                'success' => true,
                'message' => 'Department added successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Database error: ' . $conn->error
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Department name is required.'
        ]);
    }

    $conn->close();
    exit;
}

echo json_encode([
    'success' => false,
    'message' => 'Invalid request method.'
]);
exit;
?>

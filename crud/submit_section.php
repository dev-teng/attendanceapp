<?php
require_once '../database/config.php';

header('Content-Type: application/json');

//POST is usually used when sending data, like from a form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //isset() is a PHP function that checks whether a variable is set and is not null.
    if (isset($_POST['sectName'], $_POST['departmentSelect']) && !empty(trim($_POST['sectName'])) && !empty(trim($_POST['departmentSelect']))) {
        $sectName = $conn->real_escape_string($_POST['sectName']);
        $departmentSelect = $conn->real_escape_string($_POST['departmentSelect']);

        // Check if sectionId was passed
        $sectionId = isset($_POST['sectionId']) ? $conn->real_escape_string($_POST['sectionId']) : null;

        $sql = "INSERT INTO section_details (section_id, section_name, department_id) VALUES ('$sectionId', '$sectName', '$departmentSelect')";

        if ($conn->query($sql) === TRUE) {
            echo json_encode([
                'success' => true,
                'message' => 'Section added successfully'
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
            'message' => 'Section name and department are required.'
        ]);
    }

    $conn->close();
    exit;
}
?>
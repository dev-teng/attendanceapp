<?php
require_once '../database/config.php';

header('Content-Type: application/json'); //This tells the browser (or AJAX request) that the server is returning JSON data, not HTML.

$options = [];

$result = $conn->query("SELECT * FROM department_details ORDER BY department_id DESC");

//Checks if the query returned any rows. If at least one department is found, proceed inside the block.
if ($result->num_rows > 0) {
    $options[] = ['value' => '', 'text' => 'Choose...']; // default option
    
//Converts the $options array into a JSON string and sends it as the response.
    while ($row = $result->fetch_assoc()) {
        $options[] = [
            'value' => $row['department_id'],
            'text' => $row['department_name']
        ];
    }
} else {
    $options[] = ['value' => '', 'text' => 'No departments found'];
}

echo json_encode($options);

$conn->close();
?>

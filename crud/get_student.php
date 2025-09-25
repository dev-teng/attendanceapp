<?php
require_once '../database/config.php';

$result = $conn->query("SELECT * FROM student_details 
    INNER JOIN department_details ON student_details.department_id = department_details.department_id 
    INNER JOIN section_details ON student_details.section_id = section_details.section_id 
    ORDER BY student_details.student_id DESC");

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr class='text-center'>";
        echo "<td>" . $row['student_id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['department_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['section_name']) . "</td>";
        echo "<td><input class='form-check-input' type='checkbox' id='check2' checked></td>";
        echo "<td>
                <button class='btn btn-success btn-sm edit-section' data-id='" . $row['section_id'] . "'>Edit</button>
                <button class='btn btn-danger btn-sm delete-section' data-id='" . $row['section_id'] . "'>Delete</button>
              </td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6' class='text-center'>No students found</td></tr>";
}
?>

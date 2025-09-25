<?php
require_once '../database/config.php';

//creating an empty string that will later hold the WHERE condition if filtering
$filterQuery = "";

if (isset($_GET['dept_id']) && is_numeric($_GET['dept_id'])) {
    $deptId = (int) $_GET['dept_id']; //(int) Converts dept_id to an integer for safety (to avoid SQL injection and ensure it's a number).
    $filterQuery = "WHERE section_details.department_id = $deptId";
}

$result = $conn->query("SELECT * FROM section_details INNER JOIN department_details ON 
section_details.department_id = department_details.department_id $filterQuery ORDER BY section_details.section_id DESC");

if($result->num_rows > 0) {
    //fetch_assoc() It fetches one row at a time from the result set It returns the row as an associative array, where
    //The keys are the column names from the SQL query. The values are the corresponding data.
    while($row = $result->fetch_assoc()) {
        echo "<tr class='text-center'>";
        echo "<td>" . $row['section_id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['section_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['department_name']) . "</td>";
        echo "<td>
                <button class='btn btn-success btn-sm edit-section' data-id='" . $row['section_id'] . "'>Edit</button>
                <button class='btn btn-danger btn-sm delete-section' data-id='" . $row['section_id'] . "'>Delete</button>
              </td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4' class='text-center'>No sections found</td></tr>";
}

?>
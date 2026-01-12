<?php
// 1. Ensure correct header
header('Content-Type: application/json');

// 2. Include database config
include "config.php";

// 3. Run Query
if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    $sql = "SELECT * FROM lab_reports WHERE user_id = '$user_id' ORDER BY report_date DESC";
} else {
    // Fallback or Admin view: show all or return empty?
    // Let's default to empty for security/privacy if no user_id provided
    // Or return all if that was previous behavior (but careless).
    // Let's try to be safe but robust:
    $sql = "SELECT * FROM lab_reports ORDER BY report_date DESC"; // Original behavior
}

$result = mysqli_query($conn, $sql);

$reports = array();

if ($result) {
    // 4. Fetch data
    while ($row = mysqli_fetch_assoc($result)) {
        // Optional: Ensure numbers are actually numbers/strings as needed
        $reports[] = $row;
    }

    // 5. Success Response
    echo json_encode(array(
        "status" => "success",
        "data" => $reports
    ));
} else {
    // 6. Error Response
    echo json_encode(array(
        "status" => "error",
        "message" => "Database Error: " . mysqli_error($conn),
        "data" => [] 
    ));
}
?>
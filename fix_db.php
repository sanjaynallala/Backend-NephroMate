<?php
include "config.php";

header('Content-Type: application/json');

// Check if column exists
$check_query = "SHOW COLUMNS FROM lab_reports LIKE 'user_id'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    // Column doesn't exist, add it
    $alter_query = "ALTER TABLE lab_reports ADD COLUMN user_id VARCHAR(255) NOT NULL AFTER id";
    // Note: If 'id' doesn't exist, remove 'AFTER id' or just let it append. 
    // Safer: "ALTER TABLE lab_reports ADD COLUMN user_id VARCHAR(255) NOT NULL" (appends to end)
    
    $alter_query = "ALTER TABLE lab_reports ADD COLUMN user_id VARCHAR(255) NOT NULL";
    
    if (mysqli_query($conn, $alter_query)) {
        echo json_encode(["status" => "success", "message" => "Column 'user_id' added successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error adding column: " . mysqli_error($conn)]);
    }
} else {
    echo json_encode(["status" => "success", "message" => "Column 'user_id' already exists."]);
}
?>

<?php
header("Content-Type: application/json");
error_reporting(0);
require "config.php";   // Your DB connection

$data = json_decode(file_get_contents("php://input"));

if (
    isset($data->email_or_mobile) &&
    isset($data->full_name) &&
    isset($data->age) &&
    isset($data->gender) &&
    isset($data->height) &&
    isset($data->weight)
) {
    // Sanitize inputs
    $email_or_mobile = $conn->real_escape_string($data->email_or_mobile);
    $full_name = $conn->real_escape_string($data->full_name);
    $age = intval($data->age);
    $gender = $conn->real_escape_string($data->gender);
    $height = floatval($data->height);
    $weight = floatval($data->weight);

    // Use correct table name: users
    $sql = "UPDATE users 
            SET 
                full_name = '$full_name',
                age = $age,
                gender = '$gender',
                height = $height,
                weight = $weight
            WHERE email_or_mobile = '$email_or_mobile'";

    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo json_encode([
                "status" => "success",
                "message" => "Profile updated successfully"
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "User not found or no changes made"
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Database error: " . $conn->error
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Missing required fields"
    ]);
}

$conn->close();
?>

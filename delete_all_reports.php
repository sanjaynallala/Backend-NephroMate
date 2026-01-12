<?php
header('Content-Type: application/json');
require 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->user_id)) {
    echo json_encode(["status" => "error", "message" => "Missing user_id"]);
    exit();
}

$user_id = $conn->real_escape_string($data->user_id);

$sql = "DELETE FROM lab_reports WHERE user_id = '$user_id'";

if ($conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo json_encode(["status" => "success", "message" => "All reports deleted successfully"]);
    } else {
        echo json_encode(["status" => "success", "message" => "No reports found to delete"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Error deleting reports: " . $conn->error]);
}

$conn->close();
?>

<?php
include "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'];
$report_date = $data['report_date'];
$creatinine  = $data['creatinine'];
$egfr        = $data['egfr'];
$potassium  = $data['potassium'];
$hemoglobin = $data['hemoglobin'];
$albumin    = $data['albumin'];
$sodium     = $data['sodium'];
$calcium   = $data['calcium'];
$phosphorus       = $data['phosphorus'];

$sql = "INSERT INTO lab_reports 
(user_id, report_date, creatinine, egfr, potassium, hemoglobin, albumin, sodium, calcium, phosphorus)
VALUES 
('$user_id', '$report_date', '$creatinine', '$egfr', '$potassium', '$hemoglobin', '$albumin', '$sodium', '$calcium', '$phosphorus')";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        "status" => "success",
        "message" => "Report saved successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to save report"
    ]);
}
?>

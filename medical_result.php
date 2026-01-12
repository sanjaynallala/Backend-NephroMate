<?php
include "config.php";
header("Content-Type: application/json");

/* Fetch latest report */
$sql = "SELECT 
            creatinine,
            egfr,
            potassium,
            hemoglobin,
            albumin,
            sodium,
            chloride,
            urea
        FROM lab_reports
        ORDER BY report_date DESC
        LIMIT 1";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "No medical report found"
    ]);
    exit;
}

$row = mysqli_fetch_assoc($result);

$issues = [];

/* Normal range checks */
if ($row['creatinine'] < 0.6 || $row['creatinine'] > 1.3) $issues[] = "Creatinine";
if ($row['egfr'] < 60) $issues[] = "eGFR";
if ($row['potassium'] < 3.5 || $row['potassium'] > 5.1) $issues[] = "Potassium";
if ($row['hemoglobin'] < 12 || $row['hemoglobin'] > 17) $issues[] = "Hemoglobin";
if ($row['albumin'] < 3.5 || $row['albumin'] > 5.5) $issues[] = "Albumin";
if ($row['sodium'] < 135 || $row['sodium'] > 145) $issues[] = "Sodium";
if ($row['chloride'] < 98 || $row['chloride'] > 107) $issues[] = "Chloride";
if ($row['urea'] < 15 || $row['urea'] > 45) $issues[] = "Urea";

/* Final decision */
if (empty($issues)) {
    echo json_encode([
        "status" => "ok",
        "message" => "All parameters are normal. Everything is OK ✅"
    ]);
} else {
    echo json_encode([
        "status" => "warning",
        "message" => "Some values are abnormal. Please consult a doctor ⚠️",
        "abnormal_parameters" => $issues
    ]);
}
?>

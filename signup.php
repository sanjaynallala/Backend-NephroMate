<?php
include "config.php";

header("Content-Type: application/json");

// Read JSON input
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// If JSON is empty, fallback to POST form-data
if (!is_array($data)) {
    $data = $_POST;
}

// Validate request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method"
    ]);
    exit;
}

// Read values
$full_name = trim($data["full_name"] ?? "");
$email_or_mobile = trim($data["email_or_mobile"] ?? "");
$age = intval($data["age"] ?? 0);
$gender = trim($data["gender"] ?? "");
$height = floatval($data["height"] ?? 0);
$weight = floatval($data["weight"] ?? 0);
$password = $data["password"] ?? "";
$confirm_password = $data["confirm_password"] ?? "";

// Validation
if (
    $full_name === "" ||
    $email_or_mobile === "" ||
    $age <= 0 ||
    $gender === "" ||
    $height <= 0 ||
    $weight <= 0 ||
    $password === "" ||
    $confirm_password === ""
) {
    echo json_encode([
        "status" => "error",
        "message" => "All fields are required"
    ]);
    exit;
}

if ($password !== $confirm_password) {
    echo json_encode([
        "status" => "error",
        "message" => "Passwords do not match"
    ]);
    exit;
}

// Check if user already exists
$check = mysqli_prepare($conn, "SELECT id FROM users WHERE email_or_mobile = ?");
mysqli_stmt_bind_param($check, "s", $email_or_mobile);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "User already exists"
    ]);
    exit;
}

// Hash password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = mysqli_prepare($conn,
    "INSERT INTO users 
    (full_name, email_or_mobile, age, gender, height, weight, password_hash)
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssisdss",
    $full_name,
    $email_or_mobile,
    $age,
    $gender,
    $height,
    $weight,
    $password_hash
);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Account created successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Registration failed"
    ]);
}
?>

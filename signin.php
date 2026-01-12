<?php
include "config.php";

header("Content-Type: application/json");

// Read RAW JSON input
$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !is_array($data)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request"
    ]);
    exit;
}

// Only required fields
$email_or_mobile = trim($data["email_or_mobile"] ?? "");
$password = $data["password"] ?? "";

// Validation
if ($email_or_mobile === "" || $password === "") {
    echo json_encode([
        "status" => "error",
        "message" => "Email/Mobile and Password are required"
    ]);
    exit;
}

// Fetch user from DB
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, full_name, password_hash, age, gender, height, weight 
     FROM users 
     WHERE email_or_mobile = ?"
);

mysqli_stmt_bind_param($stmt, "s", $email_or_mobile);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Check user
if ($user = mysqli_fetch_assoc($result)) {

    // Verify password
    if (password_verify($password, $user["password_hash"])) {

        echo json_encode([
            "status" => "success",
            "message" => "Login successful",
            "user" => [
                "id" => $user["id"],
                "full_name" => $user["full_name"],
                "email_or_mobile" => $email_or_mobile,
                "age" => $user["age"] ?? "",
                "gender" => $user["gender"] ?? "",
                "height" => $user["height"] ?? "",
                "weight" => $user["weight"] ?? ""
            ]
        ]);

    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Incorrect password"
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ]);
}
?>

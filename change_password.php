<?php
include 'config.php';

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

// Required fields
$email_or_mobile = trim($data["email_or_mobile"] ?? "");
$old_password = $data["old_password"] ?? "";
$new_password = $data["new_password"] ?? "";

// Validation
if ($email_or_mobile === "" || $old_password === "" || $new_password === "") {
    echo json_encode([
        "status" => "error",
        "message" => "All fields are required"
    ]);
    exit;
}

// Fetch user to verify old password
$check_stmt = mysqli_prepare($conn, "SELECT id, password_hash FROM users WHERE email_or_mobile = ?");
mysqli_stmt_bind_param($check_stmt, "s", $email_or_mobile);
mysqli_stmt_execute($check_stmt);
$result = mysqli_stmt_get_result($check_stmt);

if ($user = mysqli_fetch_assoc($result)) {
    // Verify OLD password
    if (password_verify($old_password, $user["password_hash"])) {
        
        // Hash NEW password
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

        // Update password
        $update_stmt = mysqli_prepare($conn, "UPDATE users SET password_hash = ? WHERE email_or_mobile = ?");
        mysqli_stmt_bind_param($update_stmt, "ss", $new_password_hash, $email_or_mobile);

        if (mysqli_stmt_execute($update_stmt)) {
             echo json_encode([
                "status" => "success",
                "message" => "Password changed successfully"
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Database error: " . mysqli_error($conn)
            ]);
        }
        mysqli_stmt_close($update_stmt);

    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Incorrect old password"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ]);
}

mysqli_stmt_close($check_stmt);
mysqli_close($conn);
?>

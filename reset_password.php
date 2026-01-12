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
$new_password = $data["new_password"] ?? "";

// Validation
if ($email_or_mobile === "" || $new_password === "") {
    echo json_encode([
        "status" => "error",
        "message" => "Email/Mobile and New Password are required"
    ]);
    exit;
}

// Check if user exists
$check_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email_or_mobile = ?");
mysqli_stmt_bind_param($check_stmt, "s", $email_or_mobile);
mysqli_stmt_execute($check_stmt);
$result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($result) === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ]);
    exit;
}
mysqli_stmt_close($check_stmt);

// Hash the new password
$new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

// Update password
$update_stmt = mysqli_prepare($conn, "UPDATE users SET password_hash = ? WHERE email_or_mobile = ?");
mysqli_stmt_bind_param($update_stmt, "ss", $new_password_hash, $email_or_mobile);

if (mysqli_stmt_execute($update_stmt)) {
    // Determine if execution was successful
    if (mysqli_stmt_affected_rows($update_stmt) >= 0) { // >= 0 because if password is same it returns 0
         // Fetch user details for auto-login response
        $user_stmt = mysqli_prepare($conn, "SELECT id, full_name, email_or_mobile FROM users WHERE email_or_mobile = ?");
        mysqli_stmt_bind_param($user_stmt, "s", $email_or_mobile);
        mysqli_stmt_execute($user_stmt);
        $user_result = mysqli_stmt_get_result($user_stmt);
        $user_data = mysqli_fetch_assoc($user_result);

        echo json_encode([
            "status" => "success",
            "message" => "Password updated successfully",
            "user" => $user_data
        ]);
    } else {
         echo json_encode([
            "status" => "error",
            "message" => "Failed to update password"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database error: " . mysqli_error($conn)
    ]);
}

mysqli_stmt_close($update_stmt);
mysqli_close($conn);
?>

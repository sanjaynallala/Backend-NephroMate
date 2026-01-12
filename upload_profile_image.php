<?php
include "config.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image']) && isset($_POST['user_id'])) {
    
    $user_id = $_POST['user_id'];
    $target_dir = "uploads/";
    
    // Create directory if not exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $original_filename = basename($_FILES["image"]["name"]);
    $imageFileType = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));
    
    // Generate unique name
    $target_file = $target_dir . "profile_" . $user_id . "_" . time() . "." . $imageFileType;
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if($check === false) {
        echo json_encode(["status" => "error", "message" => "File is not an image."]);
        exit;
    }
    
    // Size check (e.g. 5MB)
    if ($_FILES["image"]["size"] > 5000000) {
        echo json_encode(["status" => "error", "message" => "File is too large."]);
        exit;
    }
    
    // Move uploaded file
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        
        // Update User Profile in DB
        // NOTE: We store the relative path
        $db_path = $target_file;
        
        $sql = "UPDATE users SET profile_image = '$db_path' WHERE id = '$user_id'";
        
        if (mysqli_query($conn, $sql)) {
            // Success
            // Return full URL if possible, or just the path
            // Assuming config.php doesn't give BASE_URL, we'll return path.
            // Client should prepend Base URL.
            
            echo json_encode([
                "status" => "success", 
                "message" => "Image uploaded successfully.",
                "image_path" => $db_path
            ]);
        } else {
             echo json_encode(["status" => "error", "message" => "Database update failed: " . mysqli_error($conn)]);
        }
        
    } else {
        echo json_encode(["status" => "error", "message" => "Sorry, there was an error uploading your file."]);
    }
    
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Request."]);
}
?>

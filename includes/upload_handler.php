<?php
require_once 'config.php';
require_once 'auth.php';
$auth->requireRole(['admin']);

function handleMealImageUpload($file) {
    $target_dir = __DIR__ . "/../uploads/meals/";
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $max_size = 2 * 1024 * 1024; // 2MB
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    // Check for errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error_messages = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds form MAX_FILE_SIZE',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'PHP extension stopped file upload'
        ];
        $msg = $error_messages[$file['error']] ?? 'Unknown upload error';
        return ['success' => false, 'message' => 'Upload error: ' . $msg];
    }
    
    // Check file size
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'File too large. Maximum size is 2MB.'];
    }
    
    // Check file type
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_extension, $allowed_types)) {
        return ['success' => false, 'message' => 'Only JPG, JPEG, PNG, GIF, and WebP files are allowed.'];
    }
    
    // Validate MIME type
    $mime = mime_content_type($file['tmp_name']);
    
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mime, $allowed_mimes)) {
        return ['success' => false, 'message' => 'Invalid image file.'];
    }
    
    // Generate unique filename
    $filename = uniqid() . '_' . time() . '.' . $file_extension;
    $target_path = $target_dir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        return [
            'success' => true, 
            'filename' => $filename,
            'path' => $target_path,
            'url' => './uploads/meals/' . $filename
        ];
    } else {
        return ['success' => false, 'message' => 'Failed to move uploaded file.'];
    }
}

// Handle AJAX upload only (check for XMLHttpRequest header)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['meal_image']) && !empty($_POST['add_meal'])) {
    // This is a form submission from meals.php, not an AJAX request
    // Let the function be available but don't output JSON
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['meal_image']) && (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest')) {
    // This is an AJAX request, return JSON
    header('Content-Type: application/json');
    $result = handleMealImageUpload($_FILES['meal_image']);
    echo json_encode($result);
    exit;
}
?>

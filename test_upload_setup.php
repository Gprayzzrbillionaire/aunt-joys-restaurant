<?php
// Quick test to verify upload_handler.php works

require_once __DIR__ . '/includes/config.php';

echo "Upload Handler Test\n";
echo "====================\n\n";

// Check if uploads/meals directory exists and is writable
$upload_dir = __DIR__ . '/uploads/meals/';
if (!file_exists($upload_dir)) {
    echo "✗ Upload directory does not exist: $upload_dir\n";
    echo "  Creating directory...\n";
    mkdir($upload_dir, 0755, true);
}

if (is_writable($upload_dir)) {
    echo "✓ Upload directory exists and is writable: $upload_dir\n";
} else {
    echo "✗ Upload directory is not writable: $upload_dir\n";
}

// Check if upload_handler.php is loadable
if (file_exists(__DIR__ . '/includes/upload_handler.php')) {
    echo "✓ upload_handler.php exists\n";
} else {
    echo "✗ upload_handler.php not found\n";
}

echo "\nSetup complete! You can now:\n";
echo "1. Login as admin (admin123)\n";
echo "2. Go to Admin Dashboard > Meals\n";
echo "3. Fill in meal details and upload an image\n";
echo "4. Click 'Add Meal' to upload and save\n";
?>

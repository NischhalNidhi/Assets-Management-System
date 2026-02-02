<?php
// Function to handle image uploads
function upload_image($file)
{
    // Check if file was uploaded without errors
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null; // No file uploaded or upload error
    }

    $upload_dir = __DIR__ . '/uploads/';
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 2 * 1024 * 1024; // 2MB

    // Validate File Type
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($file['tmp_name']);

    if (!in_array($mime_type, $allowed_types)) {
        throw new Exception("Invalid file type. Only JPG, PNG, and GIF allowed.");
    }

    // Validate File Size
    if ($file['size'] > $max_size) {
        throw new Exception("File is too large. Max size is 2MB.");
    }

    // Generate Unique Filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('asset_', true) . '.' . $extension;
    $target_path = $upload_dir . $filename;

    // Move File
    if (!move_uploaded_file($file['tmp_name'], $target_path)) {
        throw new Exception("Failed to move uploaded file.");
    }

    // Return path relative to web root
    return 'assets/uploads/' . $filename;
}
?>
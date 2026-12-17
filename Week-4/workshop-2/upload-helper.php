<?php

// Turns the value stored in the database into a URL for <img src>.
function courseImageUrl($image): string
{
    $image = trim((string) $image);

    // Full web address or a path with a folder: use as it is
    if (preg_match('#^https?://#i', $image) || strpos($image, '/') !== false) {
        return $image;
    }

    return 'uploads/' . rawurlencode($image);
}

// Validates and saves the uploaded file (form field name: "file").
// Returns the new FILENAME only (e.g. "a1b2c3.jpg"), or null if no file was chosen.
// Throws RuntimeException with a safe message when something is wrong.
function uploadCourseImage(?array $file): ?string
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The upload failed. The file may be too large.');
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('File is too large (maximum 2 MB).');
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

    if (!isset($allowed[$type])) {
        throw new RuntimeException('Only JPG, PNG or WEBP images are allowed.');
    }

    $folder = __DIR__ . '/uploads';
    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
        throw new RuntimeException('The image could not be saved.');
    }

    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$type];
    if (!move_uploaded_file($file['tmp_name'], $folder . '/' . $name)) {
        throw new RuntimeException('The image could not be saved.');
    }

    return $name;
}

// Deletes an uploaded image from uploads/. basename() stops path tricks;
// full web addresses simply do not exist in uploads/, so nothing happens.
function removeCourseImage(?string $image): void
{
    if ($image === null || $image === '') {
        return;
    }
    $path = __DIR__ . '/uploads/' . basename($image);
    if (is_file($path)) {
        unlink($path);
    }
}

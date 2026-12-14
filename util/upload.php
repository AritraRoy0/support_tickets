<?php
// Validates and saves screenshot images attached to tickets.
// Files go in the uploads/ folder; only the file name is stored in the database.

const UPLOAD_DIR = __DIR__ . '/../uploads/';
const UPLOAD_MAX_BYTES = 2 * 1024 * 1024;   // 2 MB

/** Allowed image types: real MIME type => file extension we save it with. */
function allowed_image_types() {
    return [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
}

/**
 * Check the uploaded file in $_FILES[$field] WITHOUT saving it yet.
 * Returns one of:
 *   ['status' => 'none']                        no file was chosen
 *   ['status' => 'error', 'message' => '...']   the file isn't acceptable
 *   ['status' => 'ok', 'tmp_name' => ..., 'ext' => ...]
 */
function check_image_upload($field) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['status' => 'none'];
    }
    $file = $_FILES[$field];

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        return ['status' => 'error', 'message' => 'The image must be 2 MB or smaller.'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return ['status' => 'error', 'message' => 'The image could not be uploaded. Please try again.'];
    }
    if ($file['size'] > UPLOAD_MAX_BYTES) {
        return ['status' => 'error', 'message' => 'The image must be 2 MB or smaller.'];
    }

    // Don't trust the file name or the browser's type: read the file itself
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $types = allowed_image_types();
    if (!isset($types[$mime]) || getimagesize($file['tmp_name']) === false) {
        return ['status' => 'error', 'message' => 'Upload a JPG, PNG, GIF or WebP image.'];
    }

    return ['status' => 'ok', 'tmp_name' => $file['tmp_name'], 'ext' => $types[$mime]];
}

/**
 * Move a checked upload into uploads/ under a new random name and return
 * that name. A random name means users can't overwrite each other's files
 * or choose a dangerous name like "shell.php".
 */
function save_image_upload($checked) {
    $file_name = bin2hex(random_bytes(16)) . '.' . $checked['ext'];
    if (!move_uploaded_file($checked['tmp_name'], UPLOAD_DIR . $file_name)) {
        throw new RuntimeException('Could not move the uploaded file into uploads/.');
    }
    return $file_name;
}

/** Delete a saved upload, e.g. when its ticket is deleted or the image is replaced. */
function delete_image_upload($file_name) {
    // basename() makes sure we only ever delete inside uploads/
    $path = UPLOAD_DIR . basename((string) $file_name);
    if ($file_name && is_file($path)) {
        unlink($path);
    }
}

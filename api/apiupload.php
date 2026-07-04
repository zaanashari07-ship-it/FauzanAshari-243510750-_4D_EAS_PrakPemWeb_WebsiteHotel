<?php
// api/upload.php
require_once '../config/database.php';

$action = $_GET['action'] ?? '';

if ($action === 'upload') {
    uploadProof();
} else {
    sendResponse(false, null, 'Invalid action');
}

function uploadProof() {
    $uploadDir = '../uploads/proofs/';
    
    // Buat folder jika belum ada
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (isset($_FILES['proof'])) {
        $file = $_FILES['proof'];
        $fileName = time() . '_' . basename($file['name']);
        $targetPath = $uploadDir . $fileName;
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $fileType = mime_content_type($file['tmp_name']);
        
        if (!in_array($fileType, $allowedTypes)) {
            sendResponse(false, null, 'Hanya file JPG, PNG yang diizinkan');
        }
        
        if ($file['size'] > 2 * 1024 * 1024) {
            sendResponse(false, null, 'Ukuran file maksimal 2MB');
        }

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            sendResponse(true, [
                'filename' => $fileName,
                'path' => 'uploads/proofs/' . $fileName
            ], 'File berhasil diupload');
        } else {
            sendResponse(false, null, 'Gagal upload file');
        }
    } else {
        sendResponse(false, null, 'Tidak ada file yang diupload');
    }
}
?>
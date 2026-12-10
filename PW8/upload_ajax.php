<?php
if (!isset($_FILES['file'])) {
    echo "Tidak ada file yang diunggah.";
    exit;
}

$errors = array();
$uploadedFile = $_FILES['file'];

if (!isset($uploadedFile['error']) || $uploadedFile['error'] !== UPLOAD_ERR_OK) {
    echo "Terjadi kesalahan saat mengunggah file.";
    exit;
}

$fileName = basename((string) $uploadedFile['name']);
$fileSize = (int) $uploadedFile['size'];
$fileTmp = $uploadedFile['tmp_name'];
$fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$extensions = array("pdf", "doc", "docx", "txt");

if ($fileName === '') {
    $errors[] = "Nama file tidak valid.";
}

if (!in_array($fileExt, $extensions, true)) {
    $errors[] = "Ekstensi file yang diizinkan adalah PDF, DOC, DOCX, atau TXT.";
}

if ($fileSize > 2097152) {
    $errors[] = "Ukuran file tidak boleh lebih dari 2 MB.";
}

if (!empty($errors)) {
    echo implode(" ", $errors);
    exit;
}

$targetDirectory = __DIR__ . DIRECTORY_SEPARATOR . "documents";

if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0777, true) && !is_dir($targetDirectory)) {
    echo "Folder tujuan upload tidak dapat dibuat.";
    exit;
}

$targetFile = $targetDirectory . DIRECTORY_SEPARATOR . $fileName;

if (move_uploaded_file($fileTmp, $targetFile)) {
    echo "File berhasil diunggah.";
} else {
    echo "Gagal menyimpan file ke server.";
}

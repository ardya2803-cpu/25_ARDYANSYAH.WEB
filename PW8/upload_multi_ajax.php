<?php
$targetDirectory = "uploads/";

if (!file_exists($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

$allowedExtensions = array("jpg", "jpeg", "png", "gif");
$maxFileSize = 2 * 1024 * 1024; // 2 MB per gambar

if (!empty($_FILES['files']['name'][0])) {
    $totalFiles = count($_FILES['files']['name']);

    for ($i = 0; $i < $totalFiles; $i++) {
        $fileName = basename($_FILES['files']['name'][$i]);
        $fileSize = $_FILES['files']['size'][$i];
        $fileTmp  = $_FILES['files']['tmp_name'][$i];
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExtensions)) {
            echo "File $fileName ditolak: hanya boleh JPG, JPEG, PNG, atau GIF.<br>";
            continue;
        }
        if ($fileSize > $maxFileSize) {
            echo "File $fileName ditolak: ukuran lebih dari 2 MB.<br>";
            continue;
        }

        if (move_uploaded_file($fileTmp, $targetDirectory . $fileName)) {
            echo "Gambar $fileName berhasil diunggah.<br>";
        } else {
            echo "Gagal mengunggah gambar $fileName.<br>";
        }
    }
} else {
    echo "Tidak ada gambar yang diunggah.";
}

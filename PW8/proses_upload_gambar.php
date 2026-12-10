<?php
// Lokasi penyimpanan gambar yang diunggah
$targetDirectory = "uploads/";

if (!file_exists($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

$allowedExtensions = array("jpg", "jpeg", "png", "gif");
$maxFileSize = 5 * 1024 * 1024; // 5 MB per file

if (!empty($_FILES['files']['name'][0])) {
    $totalFiles = count($_FILES['files']['name']);

    for ($i = 0; $i < $totalFiles; $i++) {
        $fileName = basename($_FILES['files']['name'][$i]);
        $fileSize = $_FILES['files']['size'][$i];
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $targetFile = $targetDirectory . $fileName;

        // Validasi ekstensi dan ukuran tiap file
        if (!in_array($fileExt, $allowedExtensions)) {
            echo "File $fileName ditolak: hanya boleh JPG, JPEG, PNG, atau GIF.<br>";
            continue;
        }
        if ($fileSize > $maxFileSize) {
            echo "File $fileName ditolak: ukuran lebih dari 5 MB.<br>";
            continue;
        }

        if (move_uploaded_file($_FILES['files']['tmp_name'][$i], $targetFile)) {
            echo "Gambar $fileName berhasil diunggah.<br>";
        } else {
            echo "Gagal mengunggah gambar $fileName.<br>";
        }
    }
} else {
    echo "Tidak ada gambar yang diunggah.";
}

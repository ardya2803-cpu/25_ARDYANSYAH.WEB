<?php
// Fungsi untuk membuat thumbnail (lebar 200px, tinggi menyesuaikan otomatis)
function buatThumbnail($sumber, $tujuan, $lebarBaru, $ext)
{
    list($lebarAsli, $tinggiAsli) = getimagesize($sumber);

    // Tinggi dihitung dari perbandingan supaya proporsi gambar tidak berubah
    $tinggiBaru = (int) round($tinggiAsli * ($lebarBaru / $lebarAsli));

    switch ($ext) {
        case "jpg":
        case "jpeg":
            $gambarAsli = imagecreatefromjpeg($sumber);
            break;
        case "png":
            $gambarAsli = imagecreatefrompng($sumber);
            break;
        case "gif":
            $gambarAsli = imagecreatefromgif($sumber);
            break;
        default:
            return false;
    }

    $thumb = imagecreatetruecolor($lebarBaru, $tinggiBaru);

    // Supaya transparansi PNG/GIF tidak jadi hitam
    if ($ext == "png" || $ext == "gif") {
        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);
    }

    imagecopyresampled($thumb, $gambarAsli, 0, 0, 0, 0,
        $lebarBaru, $tinggiBaru, $lebarAsli, $tinggiAsli);

    switch ($ext) {
        case "jpg":
        case "jpeg":
            imagejpeg($thumb, $tujuan, 90);
            break;
        case "png":
            imagepng($thumb, $tujuan);
            break;
        case "gif":
            imagegif($thumb, $tujuan);
            break;
    }

    imagedestroy($gambarAsli);
    imagedestroy($thumb);
    return true;
}

if (isset($_POST["submit"])) {
    $targetDirectory = "uploads/";
    $thumbDirectory  = "uploads/thumbs/";

    // Buat folder thumbs kalau belum ada
    if (!file_exists($thumbDirectory)) {
        mkdir($thumbDirectory, 0777, true);
    }

    $namaFile   = basename($_FILES["fileToUpload"]["name"]);
    $targetFile = $targetDirectory . $namaFile;
    $fileType   = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $allowedExtensions = array("jpg", "jpeg", "png", "gif");
    $maxFileSize = 5 * 1024 * 1024;

    if (in_array($fileType, $allowedExtensions) && $_FILES["fileToUpload"]["size"] <= $maxFileSize) {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
            echo "File berhasil diunggah.<br>";

            $thumbFile = $thumbDirectory . "thumb_" . $namaFile;
            if (buatThumbnail($targetFile, $thumbFile, 200, $fileType)) {
                echo "Thumbnail berhasil dibuat (lebar 200px).<br>";
                echo "<img src='$thumbFile' alt='Thumbnail'>";
            } else {
                echo "Gagal membuat thumbnail.";
            }
        } else {
            echo "Gagal mengunggah file.";
        }
    } else {
        echo "File tidak valid atau melebihi ukuran maksimum yang diizinkan.";
    }
}

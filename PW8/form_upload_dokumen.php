<!DOCTYPE html>
<html>
<head>
    <title>Upload Dokumen</title>
</head>
<body>
    <!-- name input diganti jadi documentToUpload supaya cocok dengan upload.php langkah 8 -->
    <form action="upload.php" method="post" enctype="multipart/form-data">
        <input type="file" name="documentToUpload" id="documentToUpload">
        <input type="submit" value="Upload Dokumen" name="submit">
    </form>
</body>
</html>

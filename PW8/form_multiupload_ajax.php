<!DOCTYPE html>
<html>

<head>
    <title>Unggah Banyak Gambar (jQuery)</title>
</head>

<body>
    <h2>Unggah Banyak Gambar</h2>
    <form id="upload-form" action="upload_multi_ajax.php" method="post" enctype="multipart/form-data">
        <input type="file" name="files[]" id="files" multiple="multiple" accept=".jpg, .jpeg, .png, .gif">
        <input type="submit" name="submit" value="Unggah">
    </form>
    <div id="status"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="upload_multi.js"></script>
</body>

</html>

<!DOCTYPE html>
<html>
<head>
    <title>Form Upload Gambar</title>
</head>
<body>
    <h2>Upload Gambar</h2>
    <form action="proses_upload.php" method="post" enctype="multipart/form-data">
        <label>Pilih Gambar:</label>
        <input type="file" name="gambar" accept="image/*" required>
        <br><br>
        <input type="submit" name="upload" value="Upload">
    </form>
</body>
</html>

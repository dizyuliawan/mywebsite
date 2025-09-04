<?php
if (isset($_POST['upload'])) {
    $targetDir = "uploads/"; // folder tempat menyimpan gambar
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true); // buat folder jika belum ada
    }

    $fileName = basename($_FILES["gambar"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    // validasi tipe file gambar
    $allowTypes = array('jpg','jpeg','png','gif');
    if (in_array($fileType, $allowTypes)) {
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFilePath)) {
            echo "Gambar berhasil diupload.<br>";
            echo "<img src='".$targetFilePath."' width='300'>";
        } else {
            echo "Gagal mengupload gambar.";
        }
    } else {
        echo "Hanya file JPG, JPEG, PNG, & GIF yang diperbolehkan.";
    }
}
?>

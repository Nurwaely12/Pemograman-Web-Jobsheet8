<?php
$targetDirectory = "uploads/";

if (!file_exists($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

$allowedImageTypes = ['jpg', 'jpeg', 'png', 'gif'];

if (!empty($_FILES['files']['name'][0])) {
    $totalFiles = count($_FILES['files']['name']);

    for ($i = 0; $i < $totalFiles; $i++) {
        $fileName = $_FILES['files']['name'][$i];
        $fileTmp = $_FILES['files']['tmp_name'][$i];

        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($fileExtension, $allowedImageTypes)) {
            $targetFile = $targetDirectory . basename($fileName);

            if (move_uploaded_file($fileTmp, $targetFile)) {
                echo "File <strong>$fileName</strong> berhasil diunggah.<br>";
            } else {
                echo "Gagal mengunggah file <strong>$fileName</strong>.<br>";
            }
        } else {
            echo "File <strong>$fileName</strong> bukan gambar yang diizinkan.<br>";
        }
    }
} else {
    echo "Tidak ada file yang diunggah.";
}
?>

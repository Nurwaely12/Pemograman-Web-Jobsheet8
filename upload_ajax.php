<?php
if (isset($_FILES['files'])) {
    $errors = array();
    $allowed_extensions = array("jpg", "jpeg", "png", "gif");

    $total_files = count($_FILES['files']['name']);

    if (!file_exists("images")) {
        mkdir("images", 0777, true);
    }

    for ($i = 0; $i < $total_files; $i++) {
        $file_name = $_FILES['files']['name'][$i];
        $file_size = $_FILES['files']['size'][$i];
        $file_tmp  = $_FILES['files']['tmp_name'][$i];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            $errors[] = "$file_name gagal diunggah (bukan file gambar).";
            continue;
        }

        if ($file_size > 3145728) {
            $errors[] = "$file_name gagal diunggah (ukuran > 3MB).";
            continue;
        }

        move_uploaded_file($file_tmp, "images/" . $file_name);
    }

    if (empty($errors)) {
        echo "Semua file gambar berhasil diunggah ke folder.";
    } else {
        echo implode("<br>", $errors);
    }
}
?>

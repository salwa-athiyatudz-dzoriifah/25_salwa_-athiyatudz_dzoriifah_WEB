
<?php

$targetDirectory = "uploads/";

if (!is_dir($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

$allowedExtensions = array(
    "jpg", "jpeg", "png", "gif"
);

if (isset($_FILES["files"])) {

    $totalFiles = count($_FILES["files"]["name"]);

    for ($i = 0; $i < $totalFiles; $i++) {

        $fileName = basename($_FILES["files"]["name"][$i]);

        $fileType = strtolower(
            pathinfo($fileName, PATHINFO_EXTENSION)
        );

        $tmpName = $_FILES["files"]["tmp_name"][$i];

        if (
            in_array($fileType, $allowedExtensions) &&
            $_FILES["files"]["size"][$i] <= 5 * 1024 * 1024
        ) {

            $targetFile = $targetDirectory . $fileName;

            if (move_uploaded_file($tmpName, $targetFile)) {

                echo "Gambar $fileName berhasil diunggah.<br>";

            } else {

                echo "Gagal mengunggah gambar $fileName.<br>";

            }

        } else {

            echo "Gambar $fileName tidak valid atau terlalu besar.<br>";

        }
    }

} else {

    echo "Tidak ada gambar yang diunggah.";

}

?>

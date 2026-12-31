
<?php

if (isset($_FILES['file'])) {

    $errors = array();

    $fileName = basename($_FILES['file']['name']);

    $fileSize = $_FILES['file']['size'];

    $fileTmp = $_FILES['file']['tmp_name'];

    $fileExt = strtolower(
        pathinfo($fileName, PATHINFO_EXTENSION)
    );

    $extensions = array(
        "pdf", "doc", "docx", "txt"
    );

    if (!in_array($fileExt, $extensions)) {

        $errors[] = "Ekstensi file yang diizinkan adalah PDF, DOC, DOCX, atau TXT.";

    }

    if ($fileSize > 2097152) {

        $errors[] = "Ukuran file tidak boleh lebih dari 2 MB.";

    }

    if (empty($errors)) {

        if (!is_dir("documents/")) {
            mkdir("documents/", 0777, true);
        }

        if (move_uploaded_file(
            $fileTmp,
            "documents/" . $fileName
        )) {

            echo "File berhasil diunggah.";

        } else {

            echo "Gagal mengunggah file.";

        }

    } else {

        echo implode("<br>", $errors);

    }

} else {

    echo "Tidak ada file yang dipilih.";

}

?>

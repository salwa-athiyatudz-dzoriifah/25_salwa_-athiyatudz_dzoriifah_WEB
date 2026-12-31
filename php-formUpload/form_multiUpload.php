
<!DOCTYPE html>
<html>
<head>
    <title>Multiupload Gambar</title>
</head>
<body>

    <h2>Unggah Beberapa Gambar</h2>

    <form action="proses_upload.php" method="post"
          enctype="multipart/form-data">

        <input type="file" name="files[]" multiple
               accept="image/*">

        <br><br>

        <input type="submit" value="Unggah Gambar">

    </form>

</body>
</html>

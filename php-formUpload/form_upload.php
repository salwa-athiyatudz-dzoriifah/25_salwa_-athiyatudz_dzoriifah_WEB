
<!DOCTYPE html>
<html>
<head>
    <title>Upload Dokumen</title>
</head>
<body>

    <h2>Upload Dokumen</h2>

    <form action="upload.php" method="post"
          enctype="multipart/form-data">

        <input type="file" name="documentToUpload">

        <br><br>

        <input type="submit" name="submit"
               value="Upload Dokumen">

    </form>

</body>
</html>

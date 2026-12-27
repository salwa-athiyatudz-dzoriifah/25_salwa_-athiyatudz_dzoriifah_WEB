
<!DOCTYPE html>
<html>
<head>
    <title>Belajar Request</title>
</head>
<body>

<h2>Form Data</h2>

<form method="POST" action="">
    Nama:
    <input type="text" name="nama">
    <br><br>

    Usia:
    <input type="number" name="usia">
    <br><br>

    <button type="submit">Kirim</button>
</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    echo "<h3>Hasil Data REQUEST</h3>";

    echo "Nama: " . htmlspecialchars($_REQUEST['nama']);
    echo "<br>";

    echo "Usia: " . htmlspecialchars($_REQUEST['usia']);

}

?>

</body>
</html>

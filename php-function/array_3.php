
<?php
$mahasiswa = array(
    array("001", "Salwa", "Teknik Informatika"),
    array("002", "Aisyah", "Sistem Informasi"),
    array("003", "Dina", "Manajemen"),
    array("004", "Rina", "Teknik Informatika")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Daftar Mahasiswa</h2>

<table>
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Program Studi</th>
    </tr>

    <?php
    foreach ($mahasiswa as $data) {
        echo "<tr>";
        foreach ($data as $isi) {
            echo "<td>$isi</td>";
        }
        echo "</tr>";
    }
    ?>

</table>

</body>
</html>

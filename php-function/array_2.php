
<?php
$mahasiswa = array(
    "nama" => "Salwa",
    "nim" => "123456",
    "prodi" => "Teknik Informatika",
    "semester" => 3
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial;
        }

        table {
            border-collapse: collapse;
            width: 60%;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: pink;
        }
    </style>
</head>
<body>

<h2>Data Mahasiswa</h2>

<table>
    <tr>
        <th>Keterangan</th>
        <th>Data</th>
    </tr>

    <?php foreach ($mahasiswa as $key => $value) { ?>
    <tr>
        <td><?php echo ucfirst($key); ?></td>
        <td><?php echo $value; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>

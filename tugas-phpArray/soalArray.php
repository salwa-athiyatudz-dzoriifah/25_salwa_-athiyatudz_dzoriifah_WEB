<?php

$daftarNilai = [
    ['Alice', 85],
    ['Bob', 92],
    ['Charlie', 78],
    ['David', 64],
    ['Eva', 90]
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Nilai Matematika</title>
</head>
<body>
    <h2>Daftar Nilai Siswa - Matematika</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarNilai as $index => $siswa): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= $siswa[0] ?></td>
                    <td><?= $siswa[1] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

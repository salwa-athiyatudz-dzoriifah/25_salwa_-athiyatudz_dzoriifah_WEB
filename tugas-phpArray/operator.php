<?php
$a = 10;
$b = 5;

$hasilTambah = $a + $b;
$hasilKurang = $a - $b;
$hasilKali = $a * $b;
$hasilBagi = $a / $b;
$sisaBagi = $a % $b;
$pangkat = $a ** $b;

$hasilSama = ($a == $b);
$hasilTidakSama = ($a != $b);
$hasilLebihKecil = ($a < $b);
$hasilLebihBesar = ($a > $b);
$hasilLebihKecilSamaDengan = ($a <= $b);
$hasilLebihBesarSamaDengan = ($a >= $b);

$hasilIdentik = ($a === $b);
$hasilTidakIdentik = ($a !== $b);

$hasilAnd = ($a && $b);
$hasilOr = ($a || $b);
$hasilNotA = (!$a);
$hasilNotB = (!$b);

// Operator assignment
$aTambah = 10;
$aTambah += 5;

$aKurang = 10;
$aKurang -= 5;

$aKali = 10;
$aKali *= 5;

$aBagi = 10;
$aBagi /= 5;

$aMod = 10;
$aMod %= 3;

function boolToText($value) {
    return $value ? "true" : "false";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operasi PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h3 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th, td {
            border: 1px solid #dfe6e9;
            padding: 12px 14px;
            text-align: left;
        }

        th {
            background: #3498db;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9fbfc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h3>Hasil Operasi Matematika</h3>
        <table>
            <tr>
                <th>Operasi</th>
                <th>Hasil</th>
            </tr>
            <tr><td>a + b</td><td><?php echo $hasilTambah; ?></td></tr>
            <tr><td>a - b</td><td><?php echo $hasilKurang; ?></td></tr>
            <tr><td>a * b</td><td><?php echo $hasilKali; ?></td></tr>
            <tr><td>a / b</td><td><?php echo $hasilBagi; ?></td></tr>
            <tr><td>a % b</td><td><?php echo $sisaBagi; ?></td></tr>
            <tr><td>a ** b</td><td><?php echo $pangkat; ?></td></tr>
        </table>

        <h3>Hasil Perbandingan</h3>
        <table>
            <tr>
                <th>Operasi</th>
                <th>Hasil</th>
            </tr>
            <tr><td>a == b</td><td><?php echo boolToText($hasilSama); ?></td></tr>
            <tr><td>a != b</td><td><?php echo boolToText($hasilTidakSama); ?></td></tr>
            <tr><td>a < b</td><td><?php echo boolToText($hasilLebihKecil); ?></td></tr>
            <tr><td>a > b</td><td><?php echo boolToText($hasilLebihBesar); ?></td></tr>
            <tr><td>a <= b</td><td><?php echo boolToText($hasilLebihKecilSamaDengan); ?></td></tr>
            <tr><td>a >= b</td><td><?php echo boolToText($hasilLebihBesarSamaDengan); ?></td></tr>
        </table>

        <h3>Hasil Identitas</h3>
        <table>
            <tr>
                <th>Operasi</th>
                <th>Hasil</th>
            </tr>
            <tr><td>a === b</td><td><?php echo boolToText($hasilIdentik); ?></td></tr>
            <tr><td>a !== b</td><td><?php echo boolToText($hasilTidakIdentik); ?></td></tr>
        </table>

        <h3>Hasil Logika</h3>
        <table>
            <tr>
                <th>Operasi</th>
                <th>Hasil</th>
            </tr>
            <tr><td>a && b</td><td><?php echo boolToText($hasilAnd); ?></td></tr>
            <tr><td>a || b</td><td><?php echo boolToText($hasilOr); ?></td></tr>
            <tr><td>!a</td><td><?php echo boolToText($hasilNotA); ?></td></tr>
            <tr><td>!b</td><td><?php echo boolToText($hasilNotB); ?></td></tr>
        </table>

        <h3>Hasil Operator Assignment</h3>
        <table>
            <tr>
                <th>Operasi</th>
                <th>Hasil</th>
            </tr>
            <tr><td>$a += 5</td><td><?php echo $aTambah; ?></td></tr>
            <tr><td>$a -= 5</td><td><?php echo $aKurang; ?></td></tr>
            <tr><td>$a *= 5</td><td><?php echo $aKali; ?></td></tr>
            <tr><td>$a /= 5</td><td><?php echo $aBagi; ?></td></tr>
            <tr><td>$a %= 3</td><td><?php echo $aMod; ?></td></tr>
        </table>

        <?php
        $totalKursi = 45;
        $kursiTerisi = 28;

        $kursiKosong = $totalKursi - $kursiTerisi;
        $persenKosong = ($kursiKosong / $totalKursi) * 100;
        ?>

        <h3>Soal Cerita 3.6</h3>
        <table>
            <tr>
                <th>Item</th>
                <th>Nilai</th>
            </tr>
            <tr>
                <td>Total kursi</td>
                <td><?php echo $totalKursi; ?></td>
            </tr>
            <tr>
                <td>Kursi terisi</td>
                <td><?php echo $kursiTerisi; ?></td>
            </tr>
            <tr>
                <td>Kursi kosong</td>
                <td><?php echo $kursiKosong; ?></td>
            </tr>
            <tr>
                <td>Persentase kursi kosong</td>
                <td><?php echo number_format($persenKosong, 2) . "%"; ?></td>
            </tr>
        </table>
    </div>
</body>
</html>
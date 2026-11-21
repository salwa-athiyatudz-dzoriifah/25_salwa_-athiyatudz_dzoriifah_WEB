<?php
$nilaiSiswa = [85, 92, 78, 64, 90, 75, 88, 79, 70, 96];
$totalNilai = 0;

foreach ($nilaiSiswa as $nilai) {
    $totalNilai += $nilai;
}

$nilaiUrut = $nilaiSiswa;
sort($nilaiUrut);

$duaNilaiTertinggi = array_slice($nilaiUrut, -2, 2);

sort($nilaiUrut);
$duaNilaiTerendah = array_slice($nilaiUrut, 0, 2);

echo "Total nilai: {$totalNilai}<br>";
echo "Dua nilai tertinggi: " . implode(", ", $duaNilaiTertinggi) . "<br>";
echo "Dua nilai terendah: " . implode(", ", $duaNilaiTerendah);
?>
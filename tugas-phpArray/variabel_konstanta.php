<?php

$angka1 = 10;
$angka2 = 5;
$hasil = $angka1 + $angka2;
echo "Hasil penjumlahan dari {$angka1} + {$angka2} = {$hasil}" . "<br>";
?>
<?php
$benar = true;
$salah = false;
echo "variabel benar: {$benar}" . "<br>";
?>
<?php
//mendefinisikan konstanta untuk nilai tetap
define("NAMA_SITUS", "websiteku.com");
define("TAHUN_PENDIRIAN", 2023);

echo "selamat datang di" . NAMA_SITUS . ", situs yang didirikan pada tahun " . TAHUN_PENDIRIAN . ".";
?>
<?php
$a = 10;
$b = 5;
$c = $a + $b;
$d = $b * (10 * 5);
$e = $d - $c;

echo "variabel a: {$a} <br>";
echo "variabel b: {$b} <br>";
echo "variabel c: {$c} <br>";
echo "variabel d: {$d} <br>";
echo "variabel e: {$e} <br>";

var_dump($e);
?>
<?php
$nilaiMatematika = 5.1;
$nilaIpa = 6.7;
$nilaiBahasaIndonesia = 9.3;

$rataRata = ($nilaiMatematika + $nilaIpa + $nilaiBahasaIndonesia) / 3;

echo "Matematika: {$nilaiMatematika} <br>";
echo "IPA: {$nilaIpa} <br>";
echo "Bahasa Indonesia: {$nilaiBahasaIndonesia} <br>";
echo "Rata-rata nilai: {$rataRata} <br>";

var_dump($rataRata);
?>
<?php
$ApakahSiswaLulus = true;
$ApakahSiswaSudahUjian = false;

var_dump($ApakahSiswaLulus);
echo "<br>";
var_dump($ApakahSiswaSudahUjian);
?>

<?php
$NamaDepan = "ibnu";
$NamaBelakang = "jakarta";

$NamaLengkap = "{$NamaDepan} {$NamaBelakang}";
$NamaLengkap2 = $NamaDepan . ' ' . $NamaBelakang;

echo "Nama Depan: {$NamaDepan} <br>";
echo 'Nama Belakang: ' . $NamaBelakang . ' <br>';

echo $NamaLengkap;
?>

<?php
$ListMahasiswa = ["Wahid Abdullah", "elmo bachtiar", "lendis fabri"];
echo $ListMahasiswa[0] . "<br>";
?>
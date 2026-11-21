<?php
$poinPerMenang = 500;
$menangPertama = 5;
$menangTambahan = 2;

$skorPemain = ($menangPertama * $poinPerMenang) + ($menangTambahan * $poinPerMenang);
$statusHadiah = ($skorPemain > 500) ? "YA" : "TIDAK";

echo "Total skor pemain adalah: {$skorPemain}<br>";
echo "Apakah pemain mendapatkan tambahan hadiah? ({$statusHadiah})";
?>
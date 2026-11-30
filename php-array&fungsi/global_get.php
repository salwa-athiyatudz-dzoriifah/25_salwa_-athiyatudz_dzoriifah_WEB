
<?php

$nama = @$_GET['nama']; // Mengambil data nama dari URL
$usia = @$_GET['usia']; // Mengambil data usia dari URL

echo "Halo {$nama}! Apakah benar anda berusia {$usia} tahun?";

?>

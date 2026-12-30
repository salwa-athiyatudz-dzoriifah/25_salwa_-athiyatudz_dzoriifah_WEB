
<?php
$nama = "Salwa";

if (isset($nama)) {
    echo "Variabel nama telah didefinisikan.";
} else {
    echo "Variabel nama tidak ditemukan atau bernilai null.";
}

echo "<br>";

$umur = 20;

if (isset($umur) && $umur >= 18) {
    echo "Anda sudah dewasa.";
} else {
    echo "Anda belum dewasa atau variabel umur tidak ditemukan.";
}

echo "<br>";



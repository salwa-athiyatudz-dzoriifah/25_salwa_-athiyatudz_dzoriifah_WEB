<?php
$hargaProduk = 120000;
$diskon = 20;
$uangDibayar = 100000;

$hargaDiskon = $hargaProduk - ($hargaProduk * $diskon / 100);
$sisaUang = $uangDibayar - $hargaDiskon;

echo "Harga setelah diskon: Rp " . number_format($hargaDiskon, 0, ',', '.') . "<br>";
echo "Sisa uang: Rp " . number_format($sisaUang, 0, ',', '.') . "<br>";

if ($sisaUang >= 0) {
    echo "Uang pelanggan cukup untuk dibayar setelah mendapatkan diskon.";
} else {
    echo "Uang pelanggan tidak cukup untuk dibayar setelah mendapatkan diskon.";
}
?>
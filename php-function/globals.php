
<?php

$x = 10;
$y = 20;

function penjumlahan() {

    $GLOBALS['hasil'] =
        $GLOBALS['x'] + $GLOBALS['y'];

}

penjumlahan();

echo "Nilai X: " . $x . "<br>";
echo "Nilai Y: " . $y . "<br>";
echo "Hasil Penjumlahan: " . $hasil;

?>


<?php

// Soal 5.1 - Mencocokkan teks
$pattern = '/hello/';
$text = 'Hello, world!';

if (preg_match($pattern, $text)) {
    echo "Cocokkan ditemukan!";
} else {
    echo "Tidak ada cocokan!";
}

echo "<br><br>";

// Soal 5.1 - Mencocokkan huruf kecil
$pattern = '/[a-z]/';
$text = 'This is a Sample Text.';

if (preg_match($pattern, $text)) {
    echo "Huruf kecil ditemukan!";
} else {
    echo "Tidak ada huruf kecil!";
}

echo "<br><br>";

// Soal 5.2 - Mencocokkan satu atau lebih digit
$pattern = '/[0-9]+/';
$text = 'There are 123 apples.';

if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}

echo "<br><br>";

// Soal 5.4 - Menggunakan *
$pattern = '/go*d/';
$text = 'god is good.';

if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}

echo "<br><br>";

// Soal 5.5 - Menggunakan ?
$pattern = '/colou?r/';
$text = 'color and colour';

if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}

echo "<br><br>";

// Soal 5.6 - Menggunakan {n,m}
$pattern = '/go{1,3}d/';
$text = 'god good goood';

if (preg_match($pattern, $text, $matches)) {
    echo "Cocokkan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}

?>
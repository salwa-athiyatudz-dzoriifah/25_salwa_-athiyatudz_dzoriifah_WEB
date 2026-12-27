
<?php
$buah = array(
    "Apel",
    "Jeruk",
    "Mangga",
    "Pisang",
    "Anggur"
);

echo "<h2>Daftar Nama Buah</h2>";

echo "<ul>";

foreach ($buah as $item) {
    echo "<li>$item</li>";
}

echo "</ul>";
?>

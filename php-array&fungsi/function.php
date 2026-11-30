<?php

function perkenalan(){
    echo "assalamualaikum," . "<br>";
    echo "perkenalkan nama saya salwa athiyatudz" . "<br>";
    echo "senang berkenalan dengan anda" . "<br><br>";

}

//memanggil fungsi yg sudah dibuat
perkenalan() ;

echo "<hr>";

$saya ="salwa athiyatudz";
$ucapanSalam = "selamat pagi";

perkenalan($saya);
?>
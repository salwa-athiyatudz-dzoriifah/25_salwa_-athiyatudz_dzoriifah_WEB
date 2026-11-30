<?php

function hitungUmur($thn_lahir, $thn_sekarang){
    $umur = $thn_sekarang - $thn_lahir;
    return $umur;
}

function perkenalan($nama, $salam="assalamualaikum"){
    echo $salam . "<br>";
    echo "perkenalkan nama saya $nama" . "<br>";


    //memanggl fungsi lain
    echo "saya berusia " . hitungUmur(2007, 2026) . " tahun";
    echo "senang berkenalan dengan anda <br/>";

}
    //memanggil fungsi perkenalan
    perkenalan("salwa athiyatudz", "halo");
    ?>
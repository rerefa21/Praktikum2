<?php

function cetak($arr) {
    for ($x = 0; $x < count($arr); $x++) {
        echo "Nama: $arr[$x] \n";
    }
}

$nama = array("Rere", "Zani", "Disa");
cetak($nama);


echo "Setelah ditambah satu buah nilai\n";
$nama[] = "Rere";
cetak($nama);


echo "Setelah ditambah lebih dari satu buah nilai\n";
array_push($nama, "Mega", "Coca");
cetak($nama);
?>
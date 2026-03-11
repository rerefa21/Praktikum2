<?php
function cetak($arr): void {
    for ($x = 0; $x < count($arr); $x++) {
        echo "Nama: $arr[$x] \n";
    }
}

$nama = array("Andi", "Budi", "Cceep");
cetak($nama);

echo "Setelah menghapus elemen pertama menggunakan array_splice \n";
array_splice($nama, 0, 1); 
cetak($nama);
?>
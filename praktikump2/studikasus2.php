<?php
$decimal = intval($_GET['n'] ?? 255); // input dari URL
$hex = dechex($decimal);
echo "Bilangan desimal: $decimal <br>";
echo "Bilangan hexadecimal: $hex";
?>
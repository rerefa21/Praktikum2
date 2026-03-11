<?php

function Halo(int $x = 0, int $y = 0): int {
    return $x + $y;
}

echo Halo(x: 5, y: 4);

$z = Halo(x: 2, y: 2);
echo ("\n$z");
?>
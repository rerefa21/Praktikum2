<?php

function kalkulator(float $a, string $op, float $b): float|int|object|string {
    switch ($op) {
        case "+":
            return $a + $b;
        case "-":
            return $a - $b;
        case "*":
            return $a * $b;
        case "/":
            if ($b == 0) return "Error: Pembagian dengan nol tidak diperbolehkan.";
            return $a / $b;
        case "%":
            if ($b == 0) return "Error: Modulus dengan nol tidak diperbolehkan.";
            return $a % $b;
        case "**":
            return pow($a, $b);
        default:
            return "Operator tidak valid";
    }
}

echo kalkulator(3.5, "+", 5);

echo ("\n" . kalkulator(10, "/", 20)); 

echo ("\n" . kalkulator(10, "x", 20)); 
?>
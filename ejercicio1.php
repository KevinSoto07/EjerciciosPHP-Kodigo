<?php

function generarFibonacci($n) {
    $fibo = [0, 1];
    for ($i = 2; $i < $n; $i++) {
        $fibo[$i] = $fibo[$i-1] + $fibo[$i - 2];
    }

    echo "términos de la serie: ";
    foreach($fibo as $num){
        echo $num . " ";
    }
}

generarFibonacci(20);
?>
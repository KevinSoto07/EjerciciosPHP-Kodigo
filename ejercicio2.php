<?php

function esPrimo($num){
    if($num <= 1){
        return false;
    }

    for($i = 2; $i <= sqrt($num); $i++){
        if ($num % $i == 0){
            return false;
        }
    }
    return true;
}

$numero = 20;
if(esPrimo($numero)){
    echo "Es un número primo";
} else{
    echo "No es un número primo";
}

?>
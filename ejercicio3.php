<?php

function esPalindromo($texto){
    $texto = strtolower(str_replace(' ', '', $texto));
    $invertido = strrev($texto);
    if($texto == $invertido){
        echo "La cadena de texto es un palindromo";
    } else{
        echo "La cadena de texto no es un palindromo";
    }
}

esPalindromo("Anula la luna");

?>
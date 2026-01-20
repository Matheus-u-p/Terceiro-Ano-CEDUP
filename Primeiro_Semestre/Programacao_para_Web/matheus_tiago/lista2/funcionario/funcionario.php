<link rel='stylesheet' href='funcionario.css' type='text/css' />

<?php

$nome= $_POST['nome']; 
$salario= $_POST['salario'];
$tempodeempresa= $_POST['tempo'];

if($tempodeempresa <3){

    $salario_liquido = $salario + ($salario * 0.03);
    echo "$nome<br>";
    echo "$salario<br>";
    echo "$salario_liquido<br>";
}

if($tempodeempresa >=3 && $tempodeempresa <10){

    $salario_liquido = $salario + ($salario * 0.125);
    echo "$nome<br>";
    echo "$salario<br>";
    echo "$salario_liquido<br>";
}

if($tempodeempresa >=10 ){

    $salario_liquido = $salario + ($salario * 0.2);
    echo "$nome<br>";
    echo "$salario<br>";
    echo "$salario_liquido<br>";
}

?>
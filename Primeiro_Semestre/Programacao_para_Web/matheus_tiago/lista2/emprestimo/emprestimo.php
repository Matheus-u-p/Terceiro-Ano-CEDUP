<?php

$valor = $_POST['valor'];
$salario = $_POST['salario'];
$anos = $_POST['anos'];
$meses = $anos * 12; 
$prestacaomensal = $valor / $meses;  
$porcen = ($salario * 0.3);



if($prestacaomensal < $porcen){
    echo "Emprestimo Aprovado<br>";
    echo "30% do salario: $porcen<br>";
    echo "Valor da prestação: $prestacaomensal";
}

elseif($prestacaomensal >= $porcen){
    echo "Emprestimo Recusado<br>";
    echo "30% do salario: $porcen<br>";
    echo "Valor da prestação: $prestacaomensal";
}



?>
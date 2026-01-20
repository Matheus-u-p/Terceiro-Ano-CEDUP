<link rel='stylesheet' href='calculadoraresultado.css' type='text/css' />

<?php

$n1= $_POST['n1']; 
$n2= $_POST['n2'];
$opera= $_POST['opera'];

if($opera == "+"){

    $soma = $n1 + $n2;

    echo "Resultado da soma:</br>";
    echo "</br>";
    echo "$n1 + $n2 = $soma </br>";}

elseif($opera == "-"){

    $subtracao = $n1 - $n2;

    echo "Resultado da subtração:</br>";
    echo "</br>";
    echo "$n1 - $n2 = $subtracao </br>";}

elseif($opera == "*"){

    $multiplicacao = $n1 * $n2;

    echo "Resultado da multiplicação:</br>";
    echo "</br>";
    echo "$n1 * $n2 = $multiplicacao </br>";}

elseif($opera == "/"){

    if($n2 == 0){
        echo "Resultado da divisão:</br>";
        echo "</br>";
        echo "Não é possível dividir por zero. </br>";}

    else {
        $divisao = $n1 / $n2;

        echo "Resultado da divisão:</br>";
        echo "</br>";
        echo "$n1 / $n2 = $divisao </br>";}}

elseif($opera == "@"){
    $potenciacao = pow($n1, $n2);

    echo "Resultado da potenciação: </br>";
    echo "</br>";
    echo "$n1 @ $n2 = $potenciacao </br>";}
?>

</br>
<button><a href="calculadora.html">Voltar</a></button>
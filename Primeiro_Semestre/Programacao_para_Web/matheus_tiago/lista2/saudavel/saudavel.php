<link rel="stylesheet" href="saudavel.css" value="text/css"/>
<div id="caixa">
<?php

$horas = $_POST['horas'];

if($horas < 10){

    $pontos = $horas * 2;
    $dinheiro = $pontos * 0.05;

    echo "Você ganhou $pontos pontos e recebeu $dinheiro reais.";

}

elseif($horas >= 10 && $horas <=20){

    $pontos = $horas * 5;
    $dinheiro = $pontos * 0.05;

    echo "Você ganhou $pontos pontos e recebeu $dinheiro reais.";

}

elseif($horas > 20){

    $pontos = $horas * 10;
    $dinheiro = $pontos * 0.05;

    echo "Você ganhou $pontos pontos e recebeu $dinheiro reais.";

}

?>

</div>

<button><a href="saudavel.html"/>Voltar</button>
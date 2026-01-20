<link rel="stylesheet" href="terreno.css" value="text/css"/>
<div id="caixa">
<h1>Resultado</h1>
<?php

$largura= $_POST['largura']; 
$comprimento= $_POST['comprimento'];

$area = $largura * $comprimento;

if($area < 100){
echo "A área do terreno é: $area e classificado como 'terreno popular'";}

elseif($area>=100 && $area<=500){

    echo "A área do terreno é: $area e classificado como 'terreno master'";

}
elseif($area>500){

    echo "A área do terreno é: $area e classificado como 'terreno vip'";
 
}
?>

</div>
<button><a href="terreno.html"/>Voltar</button>
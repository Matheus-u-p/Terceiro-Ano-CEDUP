<link rel='stylesheet' href='pagamento.css' type='text/css' />
<div id="php">

<h1 id="relatorio">Relatório</h1>

<?php

$nome= $_POST['nome']; 
$salario= $_POST['salario'];
$meses= $_POST['meses'];

/* --------------------------------------------------*/

if($salario <= 1518.00){
    $desconto_inss = $salario / 100 * 7.5;
}

elseif($salario >= 1518.01 && $salario <=2793.88 ){
    $desconto_inss = $salario / 100 * 9;
}

elseif($salario >= 2793.89 && $salario <=4190.83 ){
    $desconto_inss = $salario / 100 * 12;
}

elseif($salario >= 4190.84 && $salario <=8157.41 ){
    $desconto_inss = $salario / 100 * 14;
}

/* --------------------------------------------------*/

if($salario < 2259.21){
    $desconto_irrf = 0;
}

elseif($salario >= 2259.21 && $salario <=2826.65 ){
    $desconto_irrf = $salario / 100 * 7.5;
}

elseif($salario >= 2826.66 && $salario <=3751.05 ){
    $desconto_irrf = $salario / 100 * 15;
}

elseif($salario >= 3751.06 && $salario <=4664.68 ){
    $desconto_irrf = $salario / 100 * 22.5;
}

elseif($salario > 4664.68 ){
    $desconto_irrf = $salario / 100 * 27.5;
}

/* --------------------------------------------------*/

$decimo = ($salario / 12)*$meses;

/* --------------------------------------------------*/

$ferias = ($salario / 12) * $meses * 1.3333;

/* --------------------------------------------------*/

$salario_liquido = ($salario - $desconto_inss) - $desconto_irrf;

/* --------------------------------------------------*/

echo "Nome do funcionário: $nome";
echo "<br>";
echo "---------------------------------------------------------------";
echo "<br>";
echo "Salario bruto do funcionário: R$ $salario";
echo "<br>";
echo "---------------------------------------------------------------";
echo "<br>";
echo "Meses trabalhados: $meses";
echo "<br>";
echo "---------------------------------------------------------------";
echo "<br>";
echo "Desconto do inss: R$ $desconto_inss";
echo "<br>";
echo "---------------------------------------------------------------";
echo "<br>";
echo "Desconto do irrf: R$ $desconto_irrf";
echo "<br>";
echo "---------------------------------------------------------------";
echo "<br>";
echo "Décimo Terceiro: R$ $decimo";
echo "<br>";
echo "---------------------------------------------------------------";
echo "<br>";
echo "Férias: R$ $ferias";
echo "<br>";
echo "---------------------------------------------------------------";
echo "<br>";
echo "Salario Liquido: R$ $salario_liquido";


?>

</div>
<button id="voltar"><a href="pagamento.html">Voltar</a></button>
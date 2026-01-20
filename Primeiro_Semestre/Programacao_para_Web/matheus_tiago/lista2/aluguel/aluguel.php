<link rel='stylesheet' href='aluguel.css' type='text/css' />
<div id="caixa">
<?php

$carro = $_POST['carro'];
$dias = $_POST['dias'];
$kms = $_POST['kms'];

if ($carro == 'Popular' || 'popular' || 'POPULAR'){
    
    if($kms <= 100){
    $preco = $dias * 90 + $kms * 0.2;
    echo "Carro popular, preço total: R$$preco ";
    }

    else {
    $preco = $dias * 90 + $kms * 0.1;
    echo "Carro popular, preço total: R$$preco ";
    }
}

elseif ($carro == 'Luxo' || 'luxo' || 'LUXO'){
    
    if($kms <= 100){
    $preco = $dias * 150 + $kms * 0.3;
    echo "Carro de luxo, preço total: R$$preco ";
    }

    else {
    $preco = $dias * 150 + $kms * 0.25;
    echo "Carro de luxo, preço total: R$$preco ";
    }
}

?>

</div>

<button><a href="aluguel.html"/>Voltar</button>
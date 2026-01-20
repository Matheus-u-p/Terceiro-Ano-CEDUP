<!DOCTYPE html>
<html lang="en">
<link rel='stylesheet' href='atv.css' type='text/css'>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Samsung</title>
</head>
<center>
<img src="Samsung.png" alt="Samsung logo" width="200" height="30">
    <h6>A Samsung é uma multinacional sul-coreana líder em tecnologia, 
        conhecida por smartphones, TVs e semicondutores. Fundada em 1938, 
        atua em diversos setores, com destaque para a Samsung Electronics e sua linha Galaxy.</h6>
<div>
<h1>Descrição da Compra</h1>
<h2>Produtos:</h2>
<p><br>_________________________________________________________________________________________________________<br></p>
<?php

$precogs25 = 0;
$preconeotv = 0;
$precoring = 0;
$precozflip = 0;
$precozfold = 0;
$precowatch = 0;
$quantidadeprodutos = 0;

if(isset($_POST['gs25']))
{
    $precogs25 = 7015;
    $quantidadeprodutos++;
    echo "<h1>Galaxy S25 Ultra</h1><br>";

    echo '<img src="s25.jpeg" alt="Galaxy S25 Ultra" width="200" height="200"><br>';

    
    echo "<h3>Descrição</h3><br>";

    echo "O Samsung Galaxy S25 Ultra, lançado em 2025, traz design refinado em titânio, tela Dynamic 
        AMOLED 2X de 6,9', câmera principal de 200 MP e processador Snapdragon 8 Elite for Galaxy. 
        Com até 16 GB de RAM, 1 TB de armazenamento e Galaxy AI, oferece desempenho poderoso e 
        recursos avançados de inteligência artificial.<br>";

    echo "<h2>Valor: </h2>" . $_POST['gs25'];

    echo "<br>______________________________________________________________________________________<br>";
}

if(isset($_POST['zfold']))
{
    $precozfold = 13110;
    $quantidadeprodutos++;
echo "<h1>Galaxy ZFOLD 6</h1><br>";

echo '<img src="zfold6.jpeg" alt="Galaxy ZFold6" width="200" height="200"><br>';


echo "<h3>Descrição</h3><br>";

echo "O Samsung Galaxy Z Fold 6 é um smartphone dobrável lançado em julho de 2024. 
            Ele tem um design mais fino e leve que seu antecessor, com tela externa de 6,3' 
            e interna de 7,6', ambas AMOLED e com 120 Hz. Possui um processador Snapdragon 8
             Gen 3, 12 GB de RAM e até 1 TB de armazenamento. O conjunto de câmeras inclui uma
              principal de 50 MP, uma teleobjetiva de 10 MP (zoom 3x) e uma ultrawide de 12 MP.
               A bateria é de 4400 mAh com carregamento rápido. Ele roda Android 14 com One UI
                6.1.1 e tem resistência à água IP48.<br>";

echo "<h2>Valor: </h2>" . $_POST['zfold'];

echo "<br>______________________________________________________________________________________<br>";
}

if(isset($_POST['zflip6']))
{
    $precozflip = 7600;
    $quantidadeprodutos++;
echo "<h1>Galaxy ZFLIP 6</h1><br>";

echo '<img src="zflip6.jpeg" alt="Galaxy ZFlip6" width="200" height="200"><br>';


echo "<h3>Descrição</h3><br>";

echo "O Samsung Galaxy Z Flip 6 é um smartphone dobrável lançado em julho de 2024. 
            Ele tem tela interna de 6,7' AMOLED 120 Hz e externa de 3,4' AMOLED. Possui 
            processador Snapdragon 8 Gen 3, 12 GB de RAM e até 512 GB de armazenamento. 
            As câmeras incluem uma principal de 50 MP e uma ultrawide de 12 MP, com frontal
             de 10 MP. A bateria é de 4000 mAh com carregamento rápido de 25W. Ele roda 
             Android 14 com One UI 6.1.1 e tem resistência IP48 contra água e poeira.<br>";

echo "<h2>Valor: </h2>" . $_POST['zflip6'];

echo "<br>______________________________________________________________________________________<br>";
}

if(isset($_POST['neo8k']))
{
    $preconeotv = 6300;
    $quantidadeprodutos++;
echo "<h1>TV Neo 8K</h1><br>";

echo '<img src="neo8k.jpeg" alt="tv neo8k" width="200" height="200"><br>';


echo "<h3>Descrição</h3><br>";

echo "As TVs Neo QLED 8K da Samsung usam Mini LEDs e inteligência artificial para
             oferecer imagem ultra detalhada, alto brilho e contraste preciso. Disponíveis 
             em tamanhos de 65' a 85', contam com upscaling de 8K via AI, som imersivo e 
             design fino. São ideais para quem busca a melhor qualidade de imagem e áudio.<br>";

echo "<h2>Valor: </h2>" . $_POST['neo8k'];

echo "<br>______________________________________________________________________________________<br>";
}

if(isset($_POST['ring']))
{
    $precoring = 3325;
    $quantidadeprodutos++;
echo "<h1>Galaxy Ring</h1><br>";

echo '<img src="ring.jpeg" alt="Galaxy ring" width="200" height="200"><br>';


echo "<h3>Descrição</h3><br>";

echo "O Samsung Galaxy Ring é um anel inteligente lançado em julho de 2024, 
            focado em saúde e bem-estar. Ele monitora batimentos cardíacos, sono, 
            temperatura da pele e atividade física. Possui bateria de até 7 dias, 
            Bluetooth 5.4, certificação IP68 e 10ATM. Disponível em Titânio Preto, 
            Prata e Ouro.<br>";

echo "<h2>Valor: </h2>" . $_POST['ring'];

echo "<br>______________________________________________________________________________________<br>";
}

if(isset($_POST['watch7']))
{
    $precowatch = 2565;
    $quantidadeprodutos++;
echo "<h1>Galaxy Watch7</h1><br>";

echo '<img src="watch7.jpeg" alt="Galaxy Watch7" width="200" height="200"><br>';


echo "<h3>Descrição</h3><br>";

echo "O Samsung Galaxy Watch 7 foi lançado em julho de 2024, com tela Super 
            AMOLED de 1,31' (40 mm) ou 1,47' (44 mm). Possui processador Exynos W1000, 
            2 GB de RAM, 32 GB de armazenamento e roda Wear OS 5. Tem sensores para ECG, 
            SpO2, pressão arterial e temperatura.<br>";

echo "<h2>Valor: </h2>" . $_POST['watch7'];

echo "<br>______________________________________________________________________________________<br>";
}


$valortotal = $precogs25+$preconeotv+$precoring+$precowatch+$precozflip+$precozfold;

if ($valortotal > 200 && $quantidadeprodutos > 5) {
    $desconto = 20;
} elseif ($valortotal > 200) {
    $desconto = 15;
} elseif ($quantidadeProdutos > 4) {
    $desconto = 10;
}

$valordesconto = $valortotal - ($valortotal * ($desconto / 100));



echo "<br>";

echo "<br><h3>Preço total: R$$valortotal</h3>";
if ($desconto > 0) {
    echo "<br><h3>Desconto aplicado: $desconto%</h3>";
    echo "<br>______________________________________________________________________________________<br>";
    echo "<br><h2>Valor final com desconto: R$$valordesconto</h2>";
}

?>
</div>
<br>
<form action="atv.html">
    <input  type="submit" id="butao" value="Voltar">
</form>
</center>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuario</title>
    <link rel="stylesheet" href="../style/geral.css">

</head>

<body>


<?php

include('../sql/conexao.php');

$email = $_POST['email'];
$senha = $_POST['senha'];
$tipo =  $_POST['tipo'];

$sql = "insert into usuario (email, senha, tipo)
                            values ('".$email."',
                                    '".md5($senha)."',
                                    '".$tipo."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Usuario cadastrado com sucesso!</h1>";
}

else{
    echo "<h1>Erro ao cadastrar!</h1>";
}

?>

</body>
</html>
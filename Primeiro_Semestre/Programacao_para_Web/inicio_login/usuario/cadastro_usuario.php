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

include('../principal/conexao.php');

$login = $_POST['login'];
$senha = $_POST['senha'];
$tipo =  $_POST['tipo'];

$sql = "insert into usuarios (login, senha, tipo)
                            values ('".$login."',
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
<form action="../usuario/listar_usuario.php" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>
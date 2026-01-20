<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FingerPass</title>
    <link rel="icon" type="image/png" href="../img/FingerPass.png">
    <link rel="stylesheet" href="../style/geral.css">

</head>

<body>
    
<?php

include('../sql/conexao.php');

$id_usuario = $_POST['id_usuario'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$tipo = $_POST['tipo'];


$sql = "UPDATE usuario set email = '$email', senha = '$senha', tipo = '$tipo'
where id_usuario = $id_usuario";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<script>alert('Atualizado com sucesso!'); window.location.href='listar_usuario.php';</script>";
}

else{
    echo "<script>alert('Erro ao atualizar!'); window.location.href='listar_usuario.php';</script>";
}

?>

</body>
</html>
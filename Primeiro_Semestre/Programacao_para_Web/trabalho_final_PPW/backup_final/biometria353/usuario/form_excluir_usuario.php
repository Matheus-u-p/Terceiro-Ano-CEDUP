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

include("../sql/conexao.php");

$id_usuario = $_GET['id_usuario'];
$sql = "DELETE FROM usuario WHERE id_usuario=".$id_usuario;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "<script>alert('Excluído com sucesso!'); window.location.href='listar_usuario.php';</script>";
    } else {
        echo "<script>alert('Erro ao excluir!'); window.location.href='listar_usuario.php';</script>";
        }
    
?>

</body>
</html>
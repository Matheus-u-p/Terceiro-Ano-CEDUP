<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link rel="stylesheet" href="../style/geral.css">

</head>


<body>
    
<?php

include("../principal/conexao.php");

$id_usuario = $_GET['id_usuario'];
$sql = "DELETE FROM usuarios WHERE id_usuario=".$id_usuario;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "<h1>Usuario excluído com sucesso!</h1>";
    } else {
        echo "<h1>Erro ao excluir o usuario!</h1>";
        }
    
?>
<form action="../usuario/listar_usuario.php" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>
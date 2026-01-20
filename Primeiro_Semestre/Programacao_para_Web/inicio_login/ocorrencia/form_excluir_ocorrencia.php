<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocorrencia</title>
        <link rel="stylesheet" href="../style/geral.css">

</head>

<body>
    


<?php

include("../principal/conexao.php");

$id_ocorrencia = $_GET['id_ocorrencia'];
$sql = "DELETE FROM ocorrencias WHERE id_ocorrencia=".$id_ocorrencia;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "<h1>Ocorrência excluída com sucesso!</h1>";
    } else {
        echo "<h1>Erro ao excluir a ocorrência!</h1>";
        }
    
?>
<form action="../ocorrencia/listar_ocorrencia.php" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos</title>
        <link rel="stylesheet" href="../style/geral.css">

</head>

<body>
    


<?php

include("../principal/conexao.php");

$id_aluno = $_GET['id_aluno'];
$sql = "DELETE FROM alunos WHERE id_aluno=".$id_aluno;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "<h1>Aluno excluído com sucesso!</h1>";
    } else {
        echo "<h1>Erro ao excluir o aluno!</h1>";
        }
    
?>
<form action="../aluno/listar_aluno.php" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>
<?php

include("conexao.php");

$id_aluno = $_GET['id_aluno'];
$sql = "DELETE FROM alunos WHERE id_aluno=".$id_aluno;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "Aluno excluído com sucesso!";
    } else {
        echo "Erro ao excluir o aluno!";
        }
    
?>
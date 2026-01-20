<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos</title>
</head>
<style>

body
{
    display: flex;
    align-items: center; /*Centraliza verticalmente*/
    justify-content: center; /*Centraliza horizontalmente*/
    height: 100vh;
    flex-direction: column; /*Empilha as divs verticalmente*/
    font-family: Arial, Helvetica, sans-serif;
    background-color: gold;
}

input
{
    padding: 8px;
    margin: 10px;
    border-radius: 10px;
    padding: 10px 20px;
    width: 300px;
    cursor: pointer;
    color: black;
    background-color: white;
}

input:hover{
    background-color: #252525;
    color: white;
    transform: scale(1.1);
}

input:focus {
  transform: scale(1.2);
}

div
{
    background-color: grey;
    border-color: black;
    border-style: solid;
    padding: 50px;
    text-align: center;
    margin: 10px 0; /*Espaço entre as divs*/
    border-radius: 10px;

}

h1, h4{    
    font-family: Arial, Helvetica, sans-serif;
    color: black;
}


</style>

<body>
    


<?php

include("conexao.php");

$id_aluno = $_GET['id_aluno'];
$sql = "DELETE FROM alunos WHERE id_aluno=".$id_aluno;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "<h1>Aluno excluído com sucesso!</h1>";
    } else {
        echo "<h1>Erro ao excluir o aluno!</h1>";
        }
    
?>
<form action="listar_aluno.php" method="post">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>
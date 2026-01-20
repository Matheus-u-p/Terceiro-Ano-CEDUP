<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocorrencia</title>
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

$id_ocorrencia = $_GET['id_ocorrencia'];
$sql = "DELETE FROM ocorrencias WHERE id_ocorrencia=".$id_ocorrencia;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "<h1>Ocorrência excluída com sucesso!</h1>";
    } else {
        echo "<h1>Erro ao excluir a ocorrência!</h1>";
        }
    
?>
<form action="listar_ocorrencia.php" method="post">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>
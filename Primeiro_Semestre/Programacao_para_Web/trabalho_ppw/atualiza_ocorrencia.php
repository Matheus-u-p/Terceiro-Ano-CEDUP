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

include('conexao.php');

$id_ocorrencia = $_POST['id_ocorrencia'];
$especificacao = $_POST['especificacao'];
$data = $_POST['data'];
$hora_ocorrencia = $_POST['hora_ocorrencia'];
$local = $_POST['local'];
$tipo_ocorrencia = $_POST['tipo_ocorrencia'];
$punicao = $_POST['punicao'];
$atendimento = $_POST['atendimento'];
$nome_aluno = $_POST['nome_aluno'];
$gravidade = $_POST['gravidade'];
$Turma = $_POST['Turma'];

$sql = "UPDATE ocorrencias set especificacao = '$especificacao', data = '$data', hora_ocorrencia = '$hora_ocorrencia', local = '$local', tipo_ocorrencia = '$tipo_ocorrencia', punicao= '$punicao', atendimento = '$atendimento', nome_aluno = '$nome_aluno', gravidade = '$gravidade', Turma = '$Turma'
where id_ocorrencia = $id_ocorrencia";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Ocorrência atualizada com sucesso!</h1>";
}

else{
    echo "<h1>Erro ao atualizar!</h1>";
}

?>
<form action="listar_ocorrencia.php" method="post">
            <input type="submit" value="VOLTAR">
          </form>
    
</body>
</html>
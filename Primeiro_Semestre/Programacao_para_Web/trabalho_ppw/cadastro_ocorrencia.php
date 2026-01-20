<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocorrencia</title>
</head>

<style>

ody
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

$especificacao = $_POST['especificacao'];
$data = $_POST['data'];
$hora_ocorrencia = $_POST['hora_ocorrencia'];
$local = $_POST['local'];
$tipo_ocorrencia = $_POST['tipo_ocorrencia'];
$punicao = $_POST['punicao'];
$atendimento = $_POST['atendimento'];
$nome_aluno = $_POST['nome_aluno'];
$Turma = $_POST['Turma'];
$gravidade = $_POST['gravidade'];

$sql = "insert into ocorrencias (especificacao, data, hora_ocorrencia, local, tipo_ocorrencia, punicao, atendimento, nome_aluno,  gravidade, Turma)
                            values ('".$especificacao."',
                                    '".$data."',
                                    '".$hora_ocorrencia."',
                                    '".$local."',
                                    '".$tipo_ocorrencia."',
                                    '".$punicao."',
                                    '".$atendimento."',
                                    '".$nome_aluno."',                                          
                                    '".$gravidade."',
                                    '".$Turma."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Ocorrência cadastrada com sucesso!</h1>";
}

else{
    echo "<h1>$sql Erro ao registrar a ocorrência!</h1>";
}

?>
<form action="listar_ocorrencia.php" method="post">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>
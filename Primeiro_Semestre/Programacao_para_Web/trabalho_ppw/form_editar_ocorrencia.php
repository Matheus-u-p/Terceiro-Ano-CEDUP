<?php

include('conexao.php');

$sql = "Select * from ocorrencias";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOE</title>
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

<center>

<div>
    
    <h1>SOE</h1>

    <form action="atualiza_ocorrencia.php" method="post">
    
        <input type="hidden" value='<?php echo $linha['id_ocorrencia']; ?>' name="id_ocorrencia"><br>
        <input type="text" value='<?php echo $linha['especificacao']; ?>' name="especificacao" placeholder="Espeficação da ocorrência:"><br>
        <input type="date" value='<?php echo $linha['data']; ?>' name="data" placeholder="Data da ocorrência:"><br>
        <input type="text" value='<?php echo $linha['hora_ocorrencia']; ?>' name="hora_ocorrencia" placeholder="O horario da ocorrência"><br>
        <input type="text" value='<?php echo $linha['local']; ?>' name="local" placeholder="Onde aconteceu:"><br>
        <input type="text" value='<?php echo $linha['tipo_ocorrencia']; ?>' name="tipo_ocorrencia" placeholder="Tipo da ocorrência:"><br>
        <input type="text" value='<?php echo $linha['punicao']; ?>' name="punicao" placeholder="Punição:"><br>
        <input type="text" value='<?php echo $linha['atendimento']; ?>' name="atendimento" placeholder="Atendente responsável:"><br>
        <input type="text" value='<?php echo $linha['nome_aluno']; ?>' name="nome_aluno" placeholder="Nome do aluno(a):"><br>
        <input type="text" value='<?php echo $linha['Turma']; ?>' name="Turma" placeholder="Turma do aluno(a):"><br>
        <input type="text" value='<?php echo $linha['gravidade']; ?>' name="gravidade" placeholder="Qual é a gravidade da ocorrência:"><br>

        <input type="submit" value="SALVAR">
  
    </form>

</div>
<form action="listar_ocorrencia.php" method="post">
            <input type="submit" value="VOLTAR">
          </form>
</center>
</body>
</html>

<?php
};

?>
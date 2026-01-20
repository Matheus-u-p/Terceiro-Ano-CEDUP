<?php

include('conexao.php');

$sql = "Select * from alunos";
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

    <form action="atualiza_aluno.php" method="post">
    
        <input type="hidden" value='<?php echo $linha['id_aluno']; ?>' name="id_aluno"><br>
        <input type="text" value='<?php echo $linha['nome']; ?>' name="nome" placeholder="Digite seu Nome:"><br>
        <input type="text" value='<?php echo $linha['cpf']; ?>' name="cpf" placeholder="Digite seu CPF:"><br>
        <input type="date" value='<?php echo $linha['data_nasc']; ?>' name="data_nasc" placeholder="Digite sua Data de Nascimento:"><br>
        <input type="text" value='<?php echo $linha['email']; ?>' name="email" placeholder="Digite seu Email:"><br>
        <input type="text" value='<?php echo $linha['telefone']; ?>' name="telefone" placeholder="Digite seu Telefone:"><br>
        <input type="text" value='<?php echo $linha['endereco']; ?>' name="endereco" placeholder="Digite seu Endereco:"><br>
        <input type="text" value='<?php echo $linha['complemento']; ?>' name="complemento" placeholder="Digite o complemento:"><br>
        <input type="text" value='<?php echo $linha['sexo']; ?>' name="sexo" placeholder="Digite seu Sexo(M/F):"><br>
        <input type="text" value='<?php echo $linha['pcd']; ?>' name="pcd" placeholder="Você é PCD(S/N):"><br>

        <input type="submit" value="SALVAR">
  
    </form>

</div>
<form action="listar_aluno.php" method="post">
            <input type="submit" value="VOLTAR">
          </form>
</center>
</body>
</html>

<?php
};

?>
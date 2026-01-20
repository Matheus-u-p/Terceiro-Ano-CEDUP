<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aluno</title>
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

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$data_nasc = $_POST['data_nasc'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$endereco = $_POST['endereco'];
$complemento = $_POST['complemento'];
$sexo = $_POST['sexo'];
$pcd = $_POST['pcd'];

$sql = "insert into alunos (nome, cpf, data_nasc, email, telefone, endereco, complemento, sexo, pcd)
                            values ('".$nome."',
                                    '".$cpf."',
                                    '".$data_nasc."',
                                    '".$email."',
                                    '".$telefone."',
                                    '".$endereco."',
                                    '".$complemento."',
                                    '".$sexo."',
                                    '".$pcd."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Aluno cadastrado com sucesso!</h1>";
}

else{
    echo "<h1>Erro ao cadastrar!</h1>";
}

?>
<form action="listar_aluno.php" method="post">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aluno</title>
        <link rel="stylesheet" href="../style/geral.css">

</head>

<body>


<?php

include('../principal/conexao.php');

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
<form action="../aluno/listar_aluno.php" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>
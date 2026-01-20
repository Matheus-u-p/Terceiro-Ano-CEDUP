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

$id_aluno = $_POST['id_aluno'];
$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$data_nasc = $_POST['data_nasc'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$endereco = $_POST['endereco'];
$complemento = $_POST['complemento'];
$sexo = $_POST['sexo'];
$pcd = $_POST['pcd'];

$sql = "UPDATE alunos set nome = '$nome', cpf = '$cpf', data_nasc = '$data_nasc', email = '$email', telefone = '$telefone', endereco = '$endereco', complemento = '$complemento', sexo = '$sexo', pcd = '$pcd'
where id_aluno = $id_aluno";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Aluno atualizado com sucesso!</h1>";
}

else{
    echo "<h1>Erro ao atualizar!</h1>";
}

?>
<form action="../aluno/listar_aluno.php" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>
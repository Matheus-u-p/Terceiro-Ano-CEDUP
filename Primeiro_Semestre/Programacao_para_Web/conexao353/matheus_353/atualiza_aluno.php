<?php

include('conexao.php');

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

$sql = "UPDATE alunos set nome = '$nome', cpf = '$cpf', data_nascimento = '$data_nasc', email = '$email', telefone = '$telefone', endereco = '$endereco', complemento = '$complemento', sexo = '$sexo', pcd = '$pcd',
where id_aluno = $id_aluno";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "Aluno atualizado com sucesso!";
}

else{
    echo "Erro ao atualizar!";
}

?>
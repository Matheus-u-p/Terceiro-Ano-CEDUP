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
    echo "Aluno cadastrado com sucesso!";
}

else{
    echo "Erro ao cadastrar!";
}

?>
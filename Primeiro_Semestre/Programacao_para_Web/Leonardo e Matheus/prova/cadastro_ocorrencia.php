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
$turma = $_POST['turma'];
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
                                    '".$turma."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "Ocorrência cadastrada com sucesso!";
}

else{
    echo "$sql Erro ao registrar a ocorrência!";
}

?>
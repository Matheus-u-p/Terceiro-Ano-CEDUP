<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocorrencia</title>
        <link rel="stylesheet" href="../style/geral.css">

</head>

<body>
    

<?php

include('../principal/conexao.php');

$nome_aluno = $_POST['nome_aluno'];
$Turma = $_POST['Turma'];
$data = $_POST['data'];
$hora_ocorrencia = $_POST['hora_ocorrencia'];
$local = $_POST['local'];
$tipo_ocorrencia = $_POST['tipo_ocorrencia'];
$especificacao = $_POST['especificacao'];
$punicao = $_POST['punicao'];
$gravidade = $_POST['gravidade'];
$atendimento = $_POST['atendimento'];


$sql = "insert into ocorrencias (nome_aluno, Turma, data, hora_ocorrencia, local, tipo_ocorrencia, especificacao, punicao,  gravidade, atendimento)
                            values ('".$nome_aluno."',
                                    '".$Turma."',
                                    '".$data."',
                                    '".$hora_ocorrencia."',
                                    '".$local."',
                                    '".$tipo_ocorrencia."',
                                    '".$especificacao."',
                                    '".$punicao."',                                          
                                    '".$gravidade."',
                                    '".$atendimento."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Ocorrência cadastrada com sucesso!</h1>";
}

else{
    echo "<h1>$sql Erro ao registrar a ocorrência!</h1>";
}

?>
<form action="../ocorrencia/listar_ocorrencia.php" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR">
          </form>
</body>
</html>



















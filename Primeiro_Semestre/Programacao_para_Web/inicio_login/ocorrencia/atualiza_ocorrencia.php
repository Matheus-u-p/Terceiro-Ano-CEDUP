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

$id_ocorrencia = $_POST['id_ocorrencia'];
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

$sql = "UPDATE ocorrencias set nome_aluno = '$nome_aluno', Turma = '$Turma', data = '$data', hora_ocorrencia = '$hora_ocorrencia', local = '$local', tipo_ocorrencia= '$tipo_ocorrencia', especificacao = '$especificacao', punicao = '$punicao', gravidade = '$gravidade', atendimento = '$atendimento'
where id_ocorrencia = $id_ocorrencia";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Ocorrência atualizada com sucesso!</h1>";
}

else{
    echo "<h1>Erro ao atualizar!</h1>";
}

?>
<form action="../ocorrencia/listar_ocorrencia.php" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR">
          </form>
    
</body>
</html>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FingerPass</title>
    <link rel="icon" type="image/png" href="../img/FingerPass.png">
    <link rel="stylesheet" href="../style/geral.css">

</head>

<body>

<?php

include('../sql/conexao.php');

$id_turma = $_POST['id_turma'];
$id_horario = $_POST['id_horario'];

$sql = "insert into hora_turma (id_turma, id_horario)
                            values ('".$id_turma."',
                                    '".$id_horario."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<script>alert('Cadastrado com sucesso!'); window.location.href='form_hora_turma.php';</script>";
}

else{
    echo "<script>alert('Erro ao cadastrar!'); window.location.href='form_hora_turma.php';</script>";
}

?>

</body>
</html>
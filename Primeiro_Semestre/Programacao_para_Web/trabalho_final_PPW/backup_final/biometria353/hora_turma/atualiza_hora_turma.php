<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horario da turma</title>
    <link rel="icon" type="image/png" href="../img/FingerPass.png">
    <link rel="stylesheet" href="../style/geral.css">

</head>

<body>
    
<?php

include('../sql/conexao.php');

$id_hora_turma = $_POST['id_hora_turma'];
$id_turma = $_POST['id_turma'];
$id_horario = $_POST['id_horario'];

$sql = "UPDATE hora_turma set id_turma = '$id_turma', id_horario = '$id_horario'
where id_hora_turma = $id_hora_turma";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<script>alert('Atualizado com sucesso!'); window.location.href='listar_hora_turma.php';</script>";
}

else{
    echo "<script>alert('Erro ao atualizar!'); window.location.href='listar_hora_turma.php';</script>";
}

?>

</body>
</html>
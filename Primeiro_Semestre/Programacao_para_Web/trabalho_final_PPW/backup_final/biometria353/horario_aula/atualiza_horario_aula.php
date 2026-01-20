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

$id_horario = $_POST['id_horario'];
$dia_semana = $_POST['dia_semana'];
$hora_inicio = $_POST['hora_inicio'];
$hora_fim = $_POST['hora_fim'];


$sql = "UPDATE horario_aula set dia_semana = '$dia_semana', hora_inicio = '$hora_inicio', hora_fim = '$hora_fim'
where id_horario = $id_horario";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<script>alert('Atualizado com sucesso!'); window.location.href='listar_horario_aula.php';</script>";
}

else{
    echo "<script>alert('Erro ao atualizar!'); window.location.href='listar_horario_aula.php';</script>";
}

?>

</body>
</html>
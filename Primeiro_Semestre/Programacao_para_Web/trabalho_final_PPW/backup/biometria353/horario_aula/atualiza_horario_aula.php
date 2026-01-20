<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HORARIOS</title>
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
    echo "<h1>Horário atualizado com sucesso!</h1>";
}

else{
    echo "<h1>Erro ao atualizar!</h1>";
}

?>

</body>
</html>
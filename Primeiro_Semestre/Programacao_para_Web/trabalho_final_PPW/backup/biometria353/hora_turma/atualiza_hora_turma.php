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

$id_hora_turma = $_POST['id_hora_turma'];
$id_turma = $_POST['id_turma'];
$id_horario = $_POST['id_horario'];



$sql = "UPDATE hora_turma set id_turma = '$id_turma', id_horario = '$id_horario'
where id_hora_turma = $id_hora_turma";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Atualizado com sucesso!</h1>";
}

else{
    echo "<h1>Erro ao atualizar!</h1>";
}

?>

</body>
</html>
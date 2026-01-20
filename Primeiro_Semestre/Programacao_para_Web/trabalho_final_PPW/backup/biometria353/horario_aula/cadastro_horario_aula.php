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

$dia_semana = $_POST['dia_semana'];
$hora_inicio = $_POST['hora_inicio']; //Tipo time, no banco e no form
$hora_fim = $_POST['hora_fim']; //Tipo time, no banco e no form

$sql = "insert into horario_aula (dia_semana, hora_inicio, hora_fim)
                            values ('".$dia_semana."',
                                    '".$hora_inicio."',
                                    '".$hora_fim."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Horario cadastrado com sucesso!</h1>";
    echo "<p>Dia da semana: ".$dia_semana."</p>";
    echo "<p>Hora início: ".$hora_inicio."</p>";
    echo "<p>Hora fim: ".$hora_fim."</p>";
}

else{
    echo "<h1>Erro ao cadastrar!</h1>";
}

?>

</body>
</html>
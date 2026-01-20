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

$dia_semana = $_POST['dia_semana'];
$hora_inicio = $_POST['hora_inicio']; //Tipo time, no banco e no form
$hora_fim = $_POST['hora_fim']; //Tipo time, no banco e no form

$sql = "insert into horario_aula (dia_semana, hora_inicio, hora_fim)
                            values ('".$dia_semana."',
                                    '".$hora_inicio."',
                                    '".$hora_fim."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<script>alert('Cadastrado com sucesso!'); window.location.href='form_horario_aula.html';</script>";
}

else{
    echo "<script>alert('Erro ao cadastrar!'); window.location.href='form_horario_aula.html';</script>";
}

?>

</body>
</html>
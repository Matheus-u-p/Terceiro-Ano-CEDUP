<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HORARIO</title>
    <link rel="stylesheet" href="../style/geral.css">

</head>

<body>

<?php

include('../sql/conexao.php');

$id_turma = $_POST['id_turma'];
$id_horario = $_POST['id_horario'];

$sql = "insert into hora_turma (id_turma, id_horario_aula)
                            values ('".$id_turma."',
                                    '".$id_horario."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Cadastrado com sucesso!</h1>";
}

else{
    echo "<h1>Erro ao cadastrar!</h1>";
}

?>

</body>
</html>
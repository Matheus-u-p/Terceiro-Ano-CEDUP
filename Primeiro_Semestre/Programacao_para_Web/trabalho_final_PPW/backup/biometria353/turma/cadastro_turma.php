<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TURMA</title>
    <link rel="stylesheet" href="../style/geral.css">

</head>

<body>

<?php

include('../sql/conexao.php');

$n_turma = $_POST['n_turma'];

$sql = "insert into turma (n_turma)
                            values ('".$n_turma."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<h1>Turma cadastrada com sucesso!</h1>";
}

else{
    echo "<h1>Erro ao cadastrar!</h1>";
}

?>

</body>
</html>
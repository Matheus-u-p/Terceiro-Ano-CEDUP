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

$n_turma = $_POST['n_turma'];

$sql = "insert into turma (n_turma)
                            values ('".$n_turma."')";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<script>alert('Cadastrado com sucesso!'); window.location.href='form_turma.html';</script>";
}

else{
    echo "<script>alert('Erro ao cadastrar!'); window.location.href='form_turma.html';</script>";
}

?>

</body>
</html>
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
$n_turma = $_POST['n_turma'];

$sql = "UPDATE turma set n_turma = '$n_turma' 
where id_turma = $id_turma";

$ret = mysqli_query($id, $sql);

if ($ret){
    echo "<script>alert('Atualizado com sucesso!'); window.location.href='listar_turma.php';</script>";
}

else{
    echo "<script>alert('Erro ao atualizar!'); window.location.href='listar_turma.php';</script>";
}

?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TURMAS</title>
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
    echo "<h1>Turma atualizada com sucesso!</h1>";
}

else{
    echo "<h1>Erro ao atualizar!</h1>";
}

?>
</body>
</html>
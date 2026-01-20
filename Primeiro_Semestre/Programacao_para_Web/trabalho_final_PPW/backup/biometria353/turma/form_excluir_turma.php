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

include("../sql/conexao.php");

$id_turma = $_GET['id_turma'];
$sql = "DELETE FROM turma WHERE id_turma=".$id_turma;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "<h1>Turma excluída com sucesso!</h1>";
    } else {
        echo "<h1>Erro ao excluir!</h1>";
        }
    
?>

</body>
</html>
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

include("../sql/conexao.php");

$id_turma = $_GET['id_turma'];
$sql = "DELETE FROM turma WHERE id_turma=".$id_turma;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "<script>alert('Excluído com sucesso!'); window.location.href='listar_turma.php';</script>";
    } else {
        echo "<script>alert('Erro ao excluir!'); window.location.href='listar_turma.php';</script>";
        }
    
?>

</body>
</html>
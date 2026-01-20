<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HORÁRIO</title>
    <link rel="stylesheet" href="../style/geral.css">

</head>

<body>
    
<?php

include("../sql/conexao.php");

$id_horario = $_GET['id_horario'];
$sql = "DELETE FROM horario_aula WHERE id_horario=".$id_horario;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "<h1>Horário excluído com sucesso!</h1>";
    } else {
        echo "<h1>Erro ao excluir o horário!</h1>";
        }
    
?>

</body>
</html>
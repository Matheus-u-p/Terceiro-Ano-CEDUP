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

$id_horario = $_GET['id_horario'];
$sql = "DELETE FROM horario_aula WHERE id_horario=".$id_horario;

$res = mysqli_query($id, $sql);

if ($res) {
    echo "<script>alert('Excluído com sucesso!'); window.location.href='listar_horario_aula.php'</script>";
    } else {
        echo "<script>alert('Erro ao excluir!'); window.location.href='listar_horario_aula.php'</script>";
        }
    
?>

</body>
</html>
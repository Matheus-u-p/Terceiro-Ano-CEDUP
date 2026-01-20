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
mysqli_report(MYSQLI_REPORT_OFF); //Evitar erro fatal

$email = $_POST['email'];
$senha = $_POST['senha'];
$tipo  = $_POST['tipo'];

$sql = "INSERT INTO usuario (email, senha, tipo)
        VALUES ('" . $email . "', '" . md5($senha) . "', '" . $tipo . "')";

$ret = mysqli_query($id, $sql);

if ($ret) {
    echo "<script>alert('Usuário cadastrado com sucesso!'); window.location.href='form_usuario.html';</script>";
    //echo "<script>alert('Usuário cadastrado com sucesso!'); window.history.back();</script>";
} else {
    if (mysqli_errno($id) == 1062) {
        echo "<script>alert('E-mail já está cadastrado!'); window.location.href='form_usuario.html';</script>";
    } else {
        echo "<script>alert('Erro ao cadastrar.'); window.location.href='form_usuario.html';</script>";
    }
}
?>

</body>
</html>

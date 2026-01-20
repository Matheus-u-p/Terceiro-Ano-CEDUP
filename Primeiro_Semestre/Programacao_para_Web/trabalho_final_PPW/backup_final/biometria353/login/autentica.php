<?php
include('../sql/conexao.php');

if (empty($_POST['email']) || empty($_POST['senha'])) {
    echo "<script>
        alert('Usuário e senha devem ser preenchidos.');
        window.location.href='../login/tela_de_login.html';
    </script>";
    exit;
}

$senha = md5($_POST['senha']);
$email = $_POST['email'];

$sql = "SELECT * FROM usuario WHERE email = '$email' AND senha = '$senha'";
$res = mysqli_query($id, $sql);
$linha = mysqli_fetch_array($res);

if ($linha) {
    session_start();
    $_SESSION['usuario'] = $linha['email'];
    $_SESSION['tipo'] = $linha['tipo']; // 'A' ou 'P'

    // Redireciona de acordo com o tipo
    if ($linha['tipo'] == 'A') {
        echo "<script>window.location.href='../inicio/tela_inicial_admin.html';</script>";
    } elseif ($linha['tipo'] == 'P') {
        echo "<script>window.location.href='../inicio/tela_inicial_professor.html';</script>";
    } else {
        echo "<script>alert('Tipo de usuário inválido.'); window.location.href='../login/tela_de_login.html';</script>";
    }
} else {
    echo "<script>
        alert('Usuário ou senha incorretos.');
        window.location.href='tela_de_login.html';
    </script>";
}
?>

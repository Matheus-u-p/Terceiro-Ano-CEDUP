<?php
include('../sql/conexao.php');

$sql = "SELECT * FROM usuario";
$res = mysqli_query($id, $sql);

while ($linha = mysqli_fetch_array($res)) { ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FingerPass</title>
    <link rel="icon" type="image/png" href="../img/FingerPass.png">
    <link rel="stylesheet" href="../style/form_cadastro.css">
</head>
<body>

<div class="form-container">
    <h1>Editar Usuario</h1>
    <form action="../usuario/atualiza_usuario.php" method="post">
        <input type="hidden" value='<?php echo $linha['id_usuario']; ?>' name="id_usuario"><br>
        <input type="text" value='<?php echo $linha['email']; ?>' name="email" placeholder="Digite seu Email:"><br>
        <input type="text" value='<?php echo $linha['senha']; ?>' name="senha" placeholder="Digite sua senha:"><br>

        <fieldset>
            <legend>Tipo:</legend>
            <label>
                <input type="radio" name="tipo" value="A" <?php echo ($linha['tipo'] == 'A') ? 'checked' : ''; ?> required> 
                Administrador
            </label> 
            <label>
                <input type="radio" name="tipo" value="P" <?php echo ($linha['tipo'] == 'P') ? 'checked' : ''; ?> required> 
                Professor
            </label> 
        </fieldset>

        <input type="submit" value="SALVAR">
    </form>

    <!-- Botão Voltar -->
<input type="submit" value="VOLTAR" onclick="window.location.href='listar_usuario.php'" class="btn-voltar">
</div>



</body>
</html>
<?php
}
?>
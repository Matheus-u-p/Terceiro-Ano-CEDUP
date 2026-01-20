<?php
include('../sql/conexao.php');

$sql = "SELECT * FROM usuario";
$res = mysqli_query($id, $sql);

while ($linha = mysqli_fetch_array($res)) { ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuario</title>
    <link rel="stylesheet" href="../style/form_cadastro.css">
</head>
<body>

<div>
    <h1>USUARIO</h1>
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
</div>

</body>
</html>
<?php
}
?>
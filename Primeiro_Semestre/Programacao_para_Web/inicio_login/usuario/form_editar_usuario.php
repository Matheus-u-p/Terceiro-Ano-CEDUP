<?php

include('../principal/conexao.php');

$sql = "Select * from usuarios";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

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
        <input type="text" value='<?php echo $linha['login']; ?>' name="login" placeholder="Digite seu Login:"><br>
        <input type="text" value='<?php echo $linha['senha']; ?>' name="senha" placeholder="Digite sua senha:"><br>
        <input type="text" value='<?php echo $linha['tipo']; ?>' name="tipo" placeholder="Digite o Tipo:"><br>

        <input type="submit" value="SALVAR">
  
    </form>

</div>
<form action="../usuario/listar_usuario.php" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR">
          </form>

</body>
</html>

<?php
};

?>
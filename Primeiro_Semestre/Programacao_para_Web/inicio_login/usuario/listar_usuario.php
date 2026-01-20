<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link rel="stylesheet" href="../style/listar.css">

</head>

<body>
<table border="1" align="center">
<tr>
     <th class=titulo colspan="6">
        <h2>LISTAR USUARIOS</h2>
    </th>
 </tr>
 <tr>
     <th>ID</th>
     <th>Login</th>
     <th>Senha</th>
     <th>Tipo</th>
     <th>Editar</th>
     <th>Excluir</th>
 </tr>

<?php

include('../principal/conexao.php');

$sql = "Select * from usuarios";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

    <tr align="center">
        <td class="id"><?php echo $linha['id_usuario']; ?></td>
        <td><?php echo $linha['login']; ?></td>
        <td><?php echo $linha['senha']; ?></td>
        <td><?php echo $linha['tipo']; ?></td>

        <td class="editar">
            <a href="../usuario/form_editar_usuario.php?id_usuario=<?php echo $linha['id_usuario']; ?>">
                <img src="../principal/edit.png" width="25" height="25">
            </a>
        </td>
            <td class="excluir">
            <a href="../usuario/form_excluir_usuario.php?id_usuario=<?php echo $linha['id_usuario']; ?>">
                <img src="../principal/excluir.png" width="25" height="25">
            </a>
        </td>
    </tr>
<?php } ?>
</table>
<form action="../principal/menu_principal.html" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR PARA O MENU">
          </form>
</body>
</html>


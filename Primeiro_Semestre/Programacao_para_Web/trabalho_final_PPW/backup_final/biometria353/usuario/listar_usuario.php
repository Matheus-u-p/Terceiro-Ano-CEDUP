<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FingerPass</title>
    <link rel="icon" type="image/png" href="../img/FingerPass.png">
    <link rel="stylesheet" href="../style/listar.css">

</head>

<body>
<table border="1" align="center">
<tr>
     <th class=titulo colspan="6">
        <h2>Listar Usuario</h2>
    </th>
 </tr>
 <tr>
     <th>ID</th>
     <th>Email</th>
     <th>Senha</th>
     <th>Tipo</th>
     <th>Editar</th>
     <th>Excluir</th>
 </tr>

<?php

include('../sql/conexao.php');

$sql = "Select * from usuario";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

    <tr align="center">
        <td class="id"><?php echo $linha['id_usuario']; ?></td>
        <td><?php echo $linha['email']; ?></td>
        <td><?php echo $linha['senha']; ?></td>
        <td><?php echo $linha['tipo']; ?></td>

        <td class="editar">
            <a href="../usuario/form_editar_usuario.php?id_usuario=<?php echo $linha['id_usuario']; ?>">
                <img src="../img/edit.png" width="25" height="25">
            </a>
        </td>
            <td class="excluir">
            <a href="../usuario/form_excluir_usuario.php?id_usuario=<?php echo $linha['id_usuario']; ?>">
                <img src="../img/excluir.png" width="25" height="25">
            </a>
        </td>
    </tr>
<?php } ?>
<tr>
     <th class="titulo" colspan="6">
        <input type="submit" value="VOLTAR" onclick="window.location.href='../inicio/tela_inicial_admin.html';" class="btn-voltar">
    </th>
</tr>
</table>


</body>
</html>


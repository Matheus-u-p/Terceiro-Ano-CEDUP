<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TURMAS</title>
    <link rel="stylesheet" href="../style/listar.css">

</head>

<body>
<table border="1" align="center">
<tr>
     <th class=titulo colspan="4">
        <h2>LISTAR TURMAS</h2>
    </th>
 </tr>
 <tr>
     <th>ID</th>
     <th>Turma</th>
     <th>Editar</th>
     <th>Excluir</th>
 </tr>

<?php

include('../sql/conexao.php');

$sql = "Select * from turma";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

    <tr align="center">
        <td class="id"><?php echo $linha['id_turma']; ?></td>
        <td><?php echo $linha['n_turma']; ?></td>

        <td class="editar">
            <a href="../turma/form_editar_turma.php?id_turma=<?php echo $linha['id_turma']; ?>">
                <img src="../img/edit.png" width="25" height="25">
            </a>
        </td>
            <td class="excluir">
            <a href="../turma/form_excluir_turma.php?id_turma=<?php echo $linha['id_turma']; ?>">
                <img src="../img/excluir.png" width="25" height="25">
            </a>
        </td>
    </tr>
<?php } ?>
</table>

</body>
</html>


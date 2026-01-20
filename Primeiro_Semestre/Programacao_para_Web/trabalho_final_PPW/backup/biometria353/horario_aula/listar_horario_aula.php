<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HORARIOS</title>
    <link rel="stylesheet" href="../style/listar.css">

</head>

<body>
<table border="1" align="center">
<tr>
     <th class=titulo colspan="6">
        <h2>LISTAR HORARIOS</h2>
    </th>
 </tr>
 <tr>
     <th>ID</th>
     <th>Dia da Semana</th>
     <th>Hora de Início</th>
     <th>Hora do Fim</th>
     <th>Editar</th>
     <th>Excluir</th>
 </tr>

<?php

include('../sql/conexao.php');

$sql = "Select * from horario_aula";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

    <tr align="center">
        <td class="id"><?php echo $linha['id_horario']; ?></td>
        <td><?php echo $linha['dia_semana']; ?></td>
        <td><?php echo $linha['hora_inicio']; ?></td>
        <td><?php echo $linha['hora_fim']; ?></td>

        <td class="editar">
            <a href="../horario_aula/form_editar_horario_aula.php?id_horario=<?php echo $linha['id_horario']; ?>">
                <img src="../img/edit.png" width="25" height="25">
            </a>
        </td>
            <td class="excluir">
            <a href="../horario_aula/form_excluir_horario_aula.php?id_horario=<?php echo $linha['id_horario']; ?>">
                <img src="../img/excluir.png" width="25" height="25">
            </a>
        </td>
    </tr>
<?php } ?>
</table>

</body>
</html>


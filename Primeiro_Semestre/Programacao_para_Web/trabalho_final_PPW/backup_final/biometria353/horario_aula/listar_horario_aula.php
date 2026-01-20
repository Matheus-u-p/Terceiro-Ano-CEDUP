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
        <h2>Listar Horarios de Aula</h2>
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
<tr>
     <th class="titulo" colspan="6">
        <input type="submit" value="VOLTAR" onclick="window.location.href='../inicio/tela_inicial_admin.html';" class="btn-voltar">
    </th>
</tr>
</table>
</body>
</html>


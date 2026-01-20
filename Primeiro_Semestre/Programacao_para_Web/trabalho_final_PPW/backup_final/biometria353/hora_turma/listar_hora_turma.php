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
     <th class="titulo" colspan="7">
        <h2>Listar Horario das Turmas</h2>
    </th>
</tr>
<tr>
     <th>ID</th>
     <th>ID_Turma</th>
     <th>ID_Horario</th>
     <th>Turma</th>
     <th>Horario</th>
     <th>Editar</th>
     <th>Excluir</th>
</tr>

<?php
include('../sql/conexao.php');

// Join para trazer os nomes de turma e dados de horário
$sql = "SELECT 
            ht.id_hora_turma, 
            ht.id_turma, 
            ht.id_horario,
            t.n_turma,
            h.dia_semana,
            h.hora_inicio,
            h.hora_fim
        FROM hora_turma ht
        JOIN turma t ON ht.id_turma = t.id_turma
        JOIN horario_aula h ON ht.id_horario = h.id_horario";

$res = mysqli_query($id, $sql);

while ($linha = mysqli_fetch_array($res)) { ?>
    <tr align="center">
        <td class="id"><?php echo $linha['id_hora_turma']; ?></td>
        <td><?php echo $linha['id_turma']; ?></td>
        <td><?php echo $linha['id_horario']; ?></td>
        <td><?php echo $linha['n_turma']; ?></td>
        <td>
            <?php
            echo $linha['dia_semana'] . " - " . $linha['hora_inicio'] . " às " . $linha['hora_fim'];
            ?>
        </td>
        <td class="editar">
            <a href="../hora_turma/form_editar_hora_turma.php?id_hora_turma=<?php echo $linha['id_hora_turma']; ?>">
                <img src="../img/edit.png" width="25" height="25">
            </a>
        </td>
        <td class="excluir">
            <a href="../hora_turma/form_excluir_hora_turma.php?id_hora_turma=<?php echo $linha['id_hora_turma']; ?>">
                <img src="../img/excluir.png" width="25" height="25">
            </a>
        </td>
    </tr>
<?php } ?>
<tr>
     <th class="titulo" colspan="7">
        <input type="submit" value="VOLTAR" onclick="window.location.href='../inicio/tela_inicial_admin.html';" class="btn-voltar">
    </th>
</tr>
</table>

</body>
</html>

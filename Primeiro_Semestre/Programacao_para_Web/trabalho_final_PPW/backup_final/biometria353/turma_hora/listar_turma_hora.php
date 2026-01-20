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
     <th class="titulo" colspan="2">
        <h2>Listar Horarios das Turmas</h2>
    </th>
</tr>
<tr>
     <th>Turma</th>
     <th>Horarios</th>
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
        JOIN horario_aula h ON ht.id_horario = h.id_horario
        ORDER BY t.n_turma, h.dia_semana";

$res = mysqli_query($id, $sql);

// Array para agrupar horários por turma
$turmas = array();

while ($linha = mysqli_fetch_array($res)) {
    $turma = $linha['n_turma'];
    $horario = $linha['dia_semana'] . " - " . $linha['hora_inicio'] . " às " . $linha['hora_fim'];
    
    if (!isset($turmas[$turma])) {
        $turmas[$turma] = array();
    }
    $turmas[$turma][] = $horario;
}

// Exibir as turmas e seus horários agrupados
foreach ($turmas as $turma => $horarios) { ?>
    <tr align="center">
        <td><?php echo $turma; ?></td>
        <td>
            <?php echo implode("<br>", $horarios); ?>
        </td>
    </tr>
<?php } ?>
<tr>
     <th class="titulo" colspan="2">
        <input type="submit" value="VOLTAR" onclick="window.location.href='../inicio/tela_inicial_professor.html';" class="btn-voltar">
    </th>
</tr>

</table>

</body>
</html>
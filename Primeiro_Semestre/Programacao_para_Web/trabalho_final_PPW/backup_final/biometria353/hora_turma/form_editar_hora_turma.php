<?php
include('../sql/conexao.php');

$id_hora_turma = $_GET['id_hora_turma']; // recebendo o ID pela URL

$sql = "SELECT * FROM hora_turma WHERE id_hora_turma = $id_hora_turma";
$res = mysqli_query($id, $sql);
$linha = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Horário da Turma</title>
    <link rel="icon" href="../img/FingerPass.png" type="image/png">
    <link rel="stylesheet" href="../style/form_cadastro.css">
</head>
<body>
<div class="form-container">
    <h1>Editar Horário da Turma</h1>
    <form action="../hora_turma/atualiza_hora_turma.php" method="post">
        <input type="hidden" name="id_hora_turma" value="<?= $linha['id_hora_turma'] ?>">

        <table>
            <tr><th>Turma:</th>
                <td>
                    <select name="id_turma">
                        <?php
                        $turmas = mysqli_query($id, "SELECT * FROM turma");
                        while ($t = mysqli_fetch_assoc($turmas)) {
                            $selected = ($t['id_turma'] == $linha['id_turma']) ? "selected" : "";
                            echo "<option value='{$t['id_turma']}' $selected>{$t['n_turma']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <tr><th>Horário:</th>
                <td>
                    <select name="id_horario">
                        <?php
                        $horarios = mysqli_query($id, "SELECT * FROM horario_aula");
                        while ($h = mysqli_fetch_assoc($horarios)) {
                            $label = $h['dia_semana'] . " - " . $h['hora_inicio'] . " às " . $h['hora_fim'];
                            $selected = ($h['id_horario'] == $linha['id_horario']) ? "selected" : "";
                            echo "<option value='{$h['id_horario']}' $selected>$label</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
        </table>

        <input type="submit" value="SALVAR">
    </form>
    <input type="submit" value="VOLTAR" onclick="window.location.href='../hora_turma/listar_hora_turma.php';" class="btn-voltar">
</div>
</body>
</html>



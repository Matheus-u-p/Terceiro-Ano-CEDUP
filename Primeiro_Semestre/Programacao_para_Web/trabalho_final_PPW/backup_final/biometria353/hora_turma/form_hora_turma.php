<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FingerPass</title>
    <link rel="icon" type="image/png" href="../img/FingerPass.png">
    <link rel="stylesheet" href="../style/form_cadastro.css">

</head>
<body>

<div class="form-container">
    
    <h1>Horario das Turmas</h1>

    <form action="../hora_turma/cadastro_hora_turma.php" method="post">
<table>
    <tr>
        <th colspan="2"><h3>Cadastrar Horario das Turmas</h3></th>
    </tr>

    <?php include("../sql/conexao.php"); ?>

    <tr>
        <th>Turma:</th>
        <td>
            <select name="id_turma">
                <?php
                $sql = "SELECT * FROM turma";
                $res = mysqli_query($id, $sql);

                while ($linha = mysqli_fetch_array($res)) {
                    echo "<option value='" . $linha['id_turma'] . "'>" . 
                        $linha['n_turma'] . "</option>";
                }
                ?>
            </select>
        </td>
    </tr>

    <tr>
        <th>Horário:</th>
        <td>
            <select name="id_horario">
                <?php
                $sql = "SELECT * FROM horario_aula";
                $res = mysqli_query($id, $sql);

                while ($linha = mysqli_fetch_array($res)) {
                    echo "<option value='" . $linha['id_horario'] . "'>" . 
                        $linha['dia_semana'] . " - " . $linha['hora_inicio'] . " às " . $linha['hora_fim'] . "</option>";
                }
                ?>
            </select>
        </td>
    </tr>

</table>
<input type="submit" value="ENVIAR">
     
</form>
<input type="submit" value="VOLTAR" onclick="window.location.href='../inicio/tela_inicial_admin.html';" class="btn-voltar">
</div>

</body>
</html>








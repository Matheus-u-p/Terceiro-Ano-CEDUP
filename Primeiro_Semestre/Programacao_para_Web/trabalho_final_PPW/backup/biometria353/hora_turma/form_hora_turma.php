<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIOMETRIA</title>
    <link rel="stylesheet" href="../style/form_cadastro.css">

</head>
<body>

<div>
    
    <h1>HORA AULA</h1>

    <form action="../hora_turma/cadastro_hora_turma.php" method="post">
<table>
    <tr>
        <th colspan="2"><h3>Cadastrar Hora Turma</h3></th>
    </tr>

    <?php include("../sql/conexao.php"); ?>

    <tr>
        <th>Turma:</th>
        <td>
            <select name="turma">
                <?php
                $sql = "SELECT * FROM turma";
                $res = mysqli_query($id, $sql);

                while ($linha = mysqli_fetch_array($res)) {
                    echo "<option value='" . $linha['id_turma'] . "'>" . $linha['n_turma'] . "</option>";
                }
                ?>
            </select>
        </td>
    </tr>

    <tr>
        <th>Horário:</th>
        <td>
            <select name="horario_aula">
                <?php
                $sql = "SELECT * FROM horario_aula";
                $res = mysqli_query($id, $sql);

                while ($linha = mysqli_fetch_array($res)) {
                    echo "<option value='" . $linha['id_horario'] . "'>" . 
                         $linha['dia_semana'] . " - " . $linha['hora_inicio'] . " às " . $linha['hora_fim'] . 
                         "</option>";
                }
                ?>
            </select>
        </td>
    </tr>

</table>
<input type="submit" value="ENVIAR">
     
</form>

</div>

</body>
</html>








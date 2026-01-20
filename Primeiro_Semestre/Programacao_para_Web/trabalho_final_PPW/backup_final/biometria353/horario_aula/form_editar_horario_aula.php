<?php
include('../sql/conexao.php');

$sql = "SELECT * FROM horario_aula";
$res = mysqli_query($id, $sql);

while ($linha = mysqli_fetch_array($res)) { ?>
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
    <h1>Editar Horarios de Aula</h1>
    <form action="../horario_aula/atualiza_horario_aula.php" method="post">
        <input type="hidden" value='<?php echo $linha['id_horario']; ?>' name="id_horario"><br>

                <fieldset>
            <legend>Dia da Semana:</legend>
            <label> <input type="radio" name="dia_semana" value="2" <?php echo ($linha['dia_semana'] == '2') ? 'checked' : ''; ?> required> Segunda-Feira </label> 
            <label> <input type="radio" name="dia_semana" value="3" <?php echo ($linha['dia_semana'] == '3') ? 'checked' : ''; ?> required> Terça-Feira </label> 
            <label> <input type="radio" name="dia_semana" value="4" <?php echo ($linha['dia_semana'] == '4') ? 'checked' : ''; ?> required> Quarta-Feira </label> 
            <label> <input type="radio" name="dia_semana" value="5" <?php echo ($linha['dia_semana'] == '5') ? 'checked' : ''; ?> required> Quinta-Feira </label>
            <label> <input type="radio" name="dia_semana" value="6" <?php echo ($linha['dia_semana'] == '6') ? 'checked' : ''; ?> required> Sexta-Feira </label> 
        </fieldset><br>

        <fieldset>
            <legend>Hora de Início:</legend>
            <label> <input type="radio" name="hora_inicio" value="07:45:00" <?php echo ($linha['hora_inicio'] == '07:45:00') ? 'checked' : ''; ?> required> 07:45 </label> 
            <label> <input type="radio" name="hora_inicio" value="08:30:00" <?php echo ($linha['hora_inicio'] == '08:30:00') ? 'checked' : ''; ?> required> 08:30 </label> 
            <label> <input type="radio" name="hora_inicio" value="13:15:00" <?php echo ($linha['hora_inicio'] == '13:15:00') ? 'checked' : ''; ?> required> 13:15 </label>
            <label> <input type="radio" name="hora_inicio" value="14:00:00" <?php echo ($linha['hora_inicio'] == '14:00:00') ? 'checked' : ''; ?> required> 14:00 </label> 
        </fieldset><br>

        <fieldset>
            <legend>Hora de Início:</legend>
            <label> <input type="radio" name="hora_fim" value="11:45:00" <?php echo ($linha['hora_fim'] == '11:45:00') ? 'checked' : ''; ?> required> 11:45 </label> 
            <label> <input type="radio" name="hora_fim" value="12:30:00" <?php echo ($linha['hora_fim'] == '12:30:00') ? 'checked' : ''; ?> required> 12:30 </label> 
            <label> <input type="radio" name="hora_fim" value="16:30:00" <?php echo ($linha['hora_fim'] == '16:30:00') ? 'checked' : ''; ?> required> 16:30 </label>
            <label> <input type="radio" name="hora_fim" value="17:15:00" <?php echo ($linha['hora_fim'] == '17:15:00') ? 'checked' : ''; ?> required> 17:15 </label>
        </fieldset><br>


        <input type="submit" value="SALVAR">
    </form>
    <input type="submit" value="VOLTAR" onclick="window.location.href='listar_horario_aula.php'" class="btn-voltar">
</div>

</body>
</html>
<?php
}
?>
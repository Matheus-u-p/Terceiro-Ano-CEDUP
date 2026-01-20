<?php

include('../sql/conexao.php');

$sql = "Select * from turma";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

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
    
    <h1>Editar Turmas</h1>

    <form action="../turma/atualiza_turma.php" method="post">
    
        <input type="hidden" value='<?php echo $linha['id_turma']; ?>' name="id_turma"><br>
        <input type="text" value='<?php echo $linha['n_turma']; ?>' name="n_turma" placeholder="Digite a turma:"><br>

        <input type="submit" value="SALVAR">
  
    </form>
<input type="submit" value="VOLTAR" onclick="window.location.href='listar_turma.php';" class="btn-voltar">
</div>

</body>
</html>

<?php
};

?>
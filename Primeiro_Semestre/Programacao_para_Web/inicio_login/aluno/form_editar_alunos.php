<?php

include('../principal/conexao.php');

$sql = "Select * from alunos";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOE</title>
        <link rel="stylesheet" href="../style/form_cadastro.css">

</head>

<body>

<div>
    
    <h1>SOE</h1>

    <form action="../aluno/atualiza_aluno.php" method="post">
    
        <input type="hidden" value='<?php echo $linha['id_aluno']; ?>' name="id_aluno"><br>
        <input type="text" value='<?php echo $linha['nome']; ?>' name="nome" placeholder="Digite seu Nome:"><br>
        <input type="text" value='<?php echo $linha['cpf']; ?>' name="cpf" placeholder="Digite seu CPF:"><br>
        <input type="date" value='<?php echo $linha['data_nasc']; ?>' name="data_nasc" placeholder="Digite sua Data de Nascimento:"><br>
        <input type="text" value='<?php echo $linha['email']; ?>' name="email" placeholder="Digite seu Email:"><br>
        <input type="text" value='<?php echo $linha['telefone']; ?>' name="telefone" placeholder="Digite seu Telefone:"><br>
        <input type="text" value='<?php echo $linha['endereco']; ?>' name="endereco" placeholder="Digite seu Endereco:"><br>
        <input type="text" value='<?php echo $linha['complemento']; ?>' name="complemento" placeholder="Digite o complemento:"><br>
        <input type="text" value='<?php echo $linha['sexo']; ?>' name="sexo" placeholder="Digite seu Sexo(M/F):"><br>
        <input type="text" value='<?php echo $linha['pcd']; ?>' name="pcd" placeholder="Você é PCD(S/N):"><br>

        <input type="submit" value="SALVAR">
  
    </form>

</div>
<form action="../aluno/listar_aluno.php" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR">
          </form>

</body>
</html>

<?php
};

?>
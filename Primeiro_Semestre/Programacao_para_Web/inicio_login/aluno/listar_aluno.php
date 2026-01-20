<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos</title>
        <link rel="stylesheet" href="../style/listar.css">

</head>

<body>
<table align="center">
    <tr>
         <th class="titulo" colspan="12">
            <h2>LISTAR ALUNOS 353</h2>
        </th>
     </tr>
 <tr>
     <th>ID</th>
     <th>Nome</th>
     <th>CPF</th>
     <th>Data Nasc</th>
     <th>Email</th>
     <th>Telefone</th>
     <th>Endereço</th>
     <th>Complemento</th>
     <th>Sexo</th>
     <th>PCD</th>
     <th>Editar</th>
     <th>Excluir</th>
 </tr>

<?php

include('../principal/conexao.php');

$sql = "Select * from alunos";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

    <tr align="center">
        <td class="id"><?php echo $linha['id_aluno']; ?></td>
        <td><?php echo $linha['nome']; ?></td>
        <td><?php echo $linha['cpf']; ?></td>
        <td><?php echo $linha['data_nasc']; ?></td>
        <td><?php echo $linha['email']; ?></td>
        <td><?php echo $linha['telefone']; ?></td>
        <td><?php echo $linha['endereco']; ?></td>
        <td><?php echo $linha['complemento']; ?></td>
        <td><?php echo $linha['sexo']; ?></td>
        <td><?php echo $linha['pcd']; ?></td>
        <td class="editar">
            <a href="../aluno/form_editar_alunos.php?id_aluno=<?php echo $linha['id_aluno']; ?>">
                <img src="../principal/edit.png" width="25" height="25">
            </a>
        </td>
            <td class="excluir">
            <a href="../aluno/form_excluir_alunos.php?id_aluno=<?php echo $linha['id_aluno']; ?>">
                <img src="../principal/excluir.png" width="25" height="25">
            </a>
        </td>
    </tr>
<?php } ?>
</table>
<form action="../principal/menu_principal.html" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR PARA O MENU">
          </form>

<form action="../login/sair.html" method="post" class="botao_voltar">
            <input type="submit" value="SAIR">
          </form>
</body>
</html>


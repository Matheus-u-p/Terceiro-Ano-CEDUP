<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos</title>
</head>
<Style>

table{
    border: 5px solid;
    border-radius: 10px;
}

body
{
    display: flex;
    align-items: center; /*Centraliza verticalmente*/
    justify-content: center; /*Centraliza horizontalmente*/
    height: 100vh;
    flex-direction: column; /*Empilha as divs verticalmente*/
    font-family: Arial, Helvetica, sans-serif;
    background-color: gold;
}

td{
    background-color: white;
    border-color: black;
}

th, #id, #editar, #excluir{
    background-color: grey;
    border-color: black;
    
}

h1, h4, #titulo{    
    font-family: Arial, Helvetica, sans-serif;
    color: black;
}

</Style>
<body>
<table border="1" align="center">
<tr>
     <th id=titulo colspan="12">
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

include('conexao.php');

$sql = "Select * from alunos";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

    <tr align="center">
        <td id="id"><?php echo $linha['id_aluno']; ?></td>
        <td><?php echo $linha['nome']; ?></td>
        <td><?php echo $linha['cpf']; ?></td>
        <td><?php echo $linha['data_nasc']; ?></td>
        <td><?php echo $linha['email']; ?></td>
        <td><?php echo $linha['telefone']; ?></td>
        <td><?php echo $linha['endereco']; ?></td>
        <td><?php echo $linha['complemento']; ?></td>
        <td><?php echo $linha['sexo']; ?></td>
        <td><?php echo $linha['pcd']; ?></td>
        <td id="editar">
            <a href="form_editar_alunos.php?id_aluno=<?php echo $linha['id_aluno']; ?>">
                <img src="edit.png" width="25" height="25">
            </a>
        </td>
            <td id="excluir">
            <a href="form_excluir_alunos.php?id_aluno=<?php echo $linha['id_aluno']; ?>">
                <img src="excluir.png" width="25" height="25">
            </a>
        </td>
    </tr>
<?php } ?>
</table>
<form action="menu_principal.html" method="post">
            <input type="submit" value="VOLTAR PARA O MENU">
          </form>
</body>
</html>


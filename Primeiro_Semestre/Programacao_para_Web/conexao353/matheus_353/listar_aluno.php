<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista</title>
</head>
<Style>
table{
    border: 5px solid;
    border-radius: 10px;
}

#titulo{
    background-color: black;
}
h2{
    color: white;
    font-family:sans-serif;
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
</body>
</html>

<?php

include('conexao.php');

$sql = "Select * from alunos";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>

    <tr align="center">
        <td><?php echo $linha['id_aluno']; ?></td>
        <td><?php echo $linha['nome']; ?></td>
        <td><?php echo $linha['cpf']; ?></td>
        <td><?php echo $linha['data_nasc']; ?></td>
        <td><?php echo $linha['email']; ?></td>
        <td><?php echo $linha['telefone']; ?></td>
        <td><?php echo $linha['endereco']; ?></td>
        <td><?php echo $linha['complemento']; ?></td>
        <td><?php echo $linha['sexo']; ?></td>
        <td><?php echo $linha['pcd']; ?></td>
        <td><a href='form_editar.php?id_aluno=<?php echo $linha['id_aluno']; ?>'><img src='edit.png' width="25" height="25"></a></td>
        <td><a href='form_excluir.php?id_aluno=<?php echo $linha['id_aluno']; };?>'><img src='excluir.png' width="25" height="25"></a></td>
    </tr>
<?php 

 

?>


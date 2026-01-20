<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocorrência</title>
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
        <h2>OCORRÊNCIA</h2>
    </th>
 </tr>
 <tr>
     <th>especificacao</th>
     <th>data</th>
     <th>hora_ocorrencia</th>
     <th>local</th>
     <th>tipo_ocorrencia</th>
     <th>punicao</th>
     <th>atendimento</th>
     <th>nome_aluno</th>
     <th>turma</th>
     <th>gravidade</th>
     <th>Editar</th>
     <th>Excluir</th>
 </tr>
</body>
</html>

<?php

include('conexao.php');

$sql = "Select * from ocorrencias";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>
    <tr align="center">
        <td><?php echo $linha['especificacao']; ?></td>
        <td><?php echo $linha['data']; ?></td>
        <td><?php echo $linha['hora_ocorrencia']; ?></td>
        <td><?php echo $linha['local']; ?></td>
        <td><?php echo $linha['tipo_ocorrencia']; ?></td>
        <td><?php echo $linha['punicao']; ?></td>
        <td><?php echo $linha['atendimento']; ?></td>
        <td><?php echo $linha['nome_aluno']; ?></td>
        <td><?php echo $linha['Turma']; ?></td>
        <td><?php echo $linha['gravidade']; ?></td>
        <td><a href='form_editar.php'><img src='edit.png' width="25" height="25"></a></td>
        <td><a href='form_excluir.php'><img src='excluir.png' width="25" height="25"></a></td>
    </tr>
<?php 

}; 

?>


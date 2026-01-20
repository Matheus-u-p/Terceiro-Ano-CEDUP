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
     <th id=titulo colspan="13">
        <h2>OCORRÊNCIA</h2>
    </th>
 </tr>
 <tr>
     <th>ID</th>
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


<?php

include('conexao.php');

$sql = "Select * from ocorrencias";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>
    <tr align="center">
        <td id="id"><?php echo $linha['id_ocorrencia']; ?></td>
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
        <td id="editar">
            <a href="form_editar_ocorrencia.php?id_ocorrencia=<?php echo $linha['id_ocorrencia']; ?>">
                <img src="edit.png" width="25" height="25">
            </a>
        </td>
        <td id="excluir">
            <a href="form_excluir_ocorrencia.php?id_ocorrencia=<?php echo $linha['id_ocorrencia']; ?>">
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



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocorrência</title>
        <link rel="stylesheet" href="../style/listar.css">

</head>

<body>
<table border="1" align="center">
<tr>
     <th class=titulo colspan="13">
        <h2>OCORRÊNCIA</h2>
    </th>
 </tr>
 <tr>
     <th>ID</th>
     <th>Nome</th>
     <th>Turma</th>
     <th>Data</th>
     <th>Hora</th>
     <th>Local</th>
     <th>Tipo</th>
     <th>Especificação</th>
     <th>Punição</th>
     <th>Gravidade</th>
     <th>Atendimento</th>
     <th>Editar</th>
     <th>Excluir</th>
 </tr>


<?php

include('../principal/conexao.php');

$sql = "Select * from ocorrencias";
$res = mysqli_query($id,$sql);

while ($linha = mysqli_fetch_array($res)){ ?>
    <tr align="center">
        <td class="id"><?php echo $linha['id_ocorrencia']; ?></td>
        <td><?php echo $linha['nome_aluno']; ?></td>
        <td><?php echo $linha['Turma']; ?></td>
        <td><?php echo $linha['data']; ?></td>
        <td><?php echo $linha['hora_ocorrencia']; ?></td>
        <td><?php echo $linha['local']; ?></td>
        <td><?php echo $linha['tipo_ocorrencia']; ?></td>
        <td><?php echo $linha['especificacao']; ?></td>
        <td><?php echo $linha['punicao']; ?></td>
        <td><?php echo $linha['gravidade']; ?></td>
        <td><?php echo $linha['atendimento']; ?></td>
        <td class="editar">
            <a href="../ocorrencia/form_editar_ocorrencia.php?id_ocorrencia=<?php echo $linha['id_ocorrencia']; ?>">
                <img src="../principal/edit.png" width="25" height="25">
            </a>
        </td>
        <td class="excluir">
            <a href="../ocorrencia/form_excluir_ocorrencia.php?id_ocorrencia=<?php echo $linha['id_ocorrencia']; ?>">
                <img src="../principal/excluir.png" width="25" height="25">
            </a>
        </td>
        </tr>
<?php } ?>
</table>
<form action="../principal/menu_principal.html" method="post" class="botao_voltar">
            <input type="submit" value="VOLTAR PARA O MENU">
          </form>
</body>
</html>



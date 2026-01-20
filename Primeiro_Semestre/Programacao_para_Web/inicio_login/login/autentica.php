<?php

    include('../principal/conexao.php');

    if((empty($_POST['login'])) OR (empty($_POST['senha']))) {
        echo "<script language='javascript'>
            alert('Usuario e senha devem ser preenchidos.');
            window.location.href='../principal/tela_de_login.html';
            </script>";
    }

    else{
       
        $senha = md5($_POST['senha']);
        $sql = "SELECT * FROM usuarios WHERE login = '".$_POST['login']."'
            AND senha = '".$senha."'";
        $res = mysqli_query($id, $sql);
        $linha = mysqli_num_rows($res);
        if($linha > 0){
            session_start();
            $_SESSION['usuario']=$_POST['login'];
            echo "<script language='javascript'>0
                window.location.href='../aluno/listar_aluno.php';
                </script>";
        }
        else {
            echo "<script language='javascript'>
            alert('Usuario ou senha incorretos.');
            window.location.href='tela_de_login.html'; </script>"; 
        }
    }
?>
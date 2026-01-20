<?php

    include('../sql/conexao.php');

    if((empty($_POST['email'])) OR (empty($_POST['senha']))) {
        echo "<script language='javascript'>
            alert('Usuario e senha devem ser preenchidos.');
            window.location.href='../login/tela_de_login.html';
            </script>";
    }

    else{
       
        $senha = md5($_POST['senha']);
        $sql = "SELECT * FROM usuario WHERE email = '".$_POST['email']."'
            AND senha = '".$senha."'";
        $res = mysqli_query($id, $sql);
        $linha = mysqli_num_rows($res);
        if($linha > 0){
            session_start();
            $_SESSION['usuario']=$_POST['email'];
            echo "<script language='javascript'>0
                window.location.href='../inicio/tela_inicial.html';
                </script>";
        }
        else {
            echo "<script language='javascript'>
            alert('Usuario ou senha incorretos.');
            window.location.href='tela_de_login.html'; </script>"; 
        }
    }
?>
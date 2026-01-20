<?php
session_start();
session_destroy();

        echo "<script language='javascript'>
            window.location.href='../login/tela_de_login.html';
            </script>";
?>
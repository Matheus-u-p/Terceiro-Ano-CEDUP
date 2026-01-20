<?php
session_start();
session_destroy();

        echo "<script language='javascript'>
            window.location.href='../principal/tela_de_login.html';
            </script>";
?>
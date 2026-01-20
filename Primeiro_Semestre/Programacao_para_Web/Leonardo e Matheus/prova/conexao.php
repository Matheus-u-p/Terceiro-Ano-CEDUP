<?php

    $dbname = "bd_leomatheus353";

    if (!/*Falso*/($id = mysqli_connect("localhost","root"))){
        echo "Não foi possível estabelecer uma conexão com o gerenciador MySQL.";
        exit;
    }

    if (!/*Falso*/($con = mysqli_select_db($id, $dbname))){
        echo "Não foi possível estabelecer uma conexão com o banco de dados $dbname.";
        exit;
    }

?>
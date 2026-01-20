<?php

$usuario= $_POST['usuario']; 
$senha= $_POST['senha'];

if($usuario == "admin" && $senha == "12345"){
    echo "Login efetuado";
}

else if($usuario != "admin" && $senha != "12345"){ 
    echo "Usuário e senha inválidos";
}

else if($usuario != "admin" && $senha == "12345"){ 
    echo "Usuário inválido";
}

else if($usuario == "admin" && $senha != "12345"){ 
    echo "Senha inválida";
}

?>

<button id="voltar"> <a href="login.html">Voltar</a></button>
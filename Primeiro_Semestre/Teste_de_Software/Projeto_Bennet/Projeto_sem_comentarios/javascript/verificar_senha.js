function verificarSenha() { 

    const emailCorreto = "teste@gmail.com"; 
    const senhaCorreta = "12345"; 

    const emailDigitado = document.getElementById("email").value; 
    const senhaDigitada = document.getElementById("senha").value; 

    const mensagem = document.getElementById("mensagem"); 

    if (senhaDigitada === senhaCorreta && emailDigitado === emailCorreto) {
        mensagem.innerText = "Login correto! Redirecionando..."; 
        mensagem.style.color = "green"; 
        setTimeout(() => {

            window.location.href = "../html/home.html"; 
        }, 2000);

    } else {
        mensagem.innerText = "Login incorreta. Tente novamente."; 
        mensagem.style.color = "red";
    }
}
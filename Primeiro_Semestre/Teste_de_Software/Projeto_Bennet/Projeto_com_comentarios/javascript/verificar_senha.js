//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

function verificarSenha() { //Função

    const emailCorreto = "teste@gmail.com"; //Define o email
    const senhaCorreta = "12345"; //Define a senha

    const emailDigitado = document.getElementById("email").value; //Obtém o valor digitado pelo usuário no campo de email
    const senhaDigitada = document.getElementById("senha").value; //Obtém o valor digitado pelo usuário no campo de senha

    const mensagem = document.getElementById("mensagem"); //Seleciona o elemento onde será exibida a mensagem

    if (senhaDigitada === senhaCorreta && emailDigitado === emailCorreto) {
        mensagem.innerText = "Login correto! Redirecionando..."; //Avisa que a senha esta correta
        mensagem.style.color = "green"; //define a mensagem em verde
        setTimeout(() => {

            window.location.href = "../html/home.html"; //redireciona para a pagina sucesso.html em 2000ms
        }, 2000);

    } else {
        mensagem.innerText = "Login incorreta. Tente novamente."; //Avisa que a senha esta incorreta
        mensagem.style.color = "red"; //define a mensagem em vermelho
    }
}

//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
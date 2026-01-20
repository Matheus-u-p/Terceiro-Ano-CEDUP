//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

function verificarSenha() { //Função

const senhaCorreta = "12345"; //Define a senha
const senhaDigitada = document.getElementById("senha").value; //Obtém o valor digitado pelo usuário no campo de senha
const mensagem = document.getElementById("mensagem"); //Seleciona o elemento onde será exibida a mensagem

if (senhaDigitada === senhaCorreta) {
    mensagem.innerText = "Senha correta! Redirecionando..."; //Avisa que a senha esta correta
    mensagem.style.color = "green"; //define a mensagem em verde
    setTimeout(() => {

    window.location.href = "sucesso.html"; //redireciona para a pagina sucesso.html em 2000ms
    }, 2000);

} else {
    mensagem.innerText = "Senha incorreta. Tente novamente."; //Avisa que a senha esta incorreta
    mensagem.style.color = "red"; //define a mensagem em vermelho
}
}

//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
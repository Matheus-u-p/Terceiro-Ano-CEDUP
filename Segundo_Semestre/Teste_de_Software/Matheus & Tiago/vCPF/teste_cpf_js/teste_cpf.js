//Matheus Uggioni Possamai
//Tiago Nathan Floriano Sebastião
//Turma: 3-53

function verificarCPF() {
    let cpf = document.getElementById("cpf").value;
    let resultado = document.getElementById("resultado");

    // Remover caracteres não numéricos
    cpf = cpf.replace(/\D/g, '');

    // Verificar se tem 11 dígitos ou todos iguais
    if (cpf.length != 11 || /^(\d)\1+$/.test(cpf)) {
        resultado.innerText = "CPF inválido!";
        resultado.style.color = "red";
        return;
    }

    // Calcular o primeiro dígito verificador
    let soma = 0;
    for (let i = 0; i < 9; i++) {
        soma += parseInt(cpf[i]) * (10 - i);
    }
    let digito1 = (soma * 10) % 11;
    if (digito1 === 10 || digito1 === 11) digito1 = 0;

    // Calcular o segundo dígito verificador
    soma = 0;
    for (let i = 0; i < 10; i++) {
        soma += parseInt(cpf[i]) * (11 - i);
    }
    let digito2 = (soma * 10) % 11;
    if (digito2 === 10 || digito2 === 11) digito2 = 0;

    // Verifica se os dígitos batem
    if (digito1 === parseInt(cpf[9]) && digito2 === parseInt(cpf[10])) {
        resultado.innerText = "CPF válido!";
        resultado.style.color = "green";
    } else {
        resultado.innerText = "CPF inválido!";
        resultado.style.color = "red";
    }
}

//Matheus Uggioni Possamai
//Tiago Nathan Floriano Sebastião
//Turma: 3-53
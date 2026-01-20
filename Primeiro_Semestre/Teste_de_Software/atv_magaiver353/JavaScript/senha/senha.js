//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

let senha = ""; //Armazena a senha do usuário 
let tentativas = 0; //Conta as tentativas

//Enquanto a senha digitada for diferente de "1234" e ainda houver tentativas disponíveis
while (senha !== "1234" && tentativas < 3) {
  senha = prompt("DIGITE A SENHA (DICA: 1234):"); //Pede a senha ao usuario
  tentativas++; //Incrementa a contagem de tentativas
}

if (senha === "1234") { //Se a senha estiver correta, permite o acesso
  alert("ACESSO PERMITIDO!");
} 
else { //Nega o acesso se a senha estiver incorreta
  alert("ACESSO NEGADO!");
}

//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
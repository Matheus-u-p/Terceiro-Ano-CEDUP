//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

//Pergunta ao usuario a idade
let idade = Number(prompt("Qual sua idade?"));

//Verifica se é menor de idadee
if (idade < 16) {
    alert("Não vota");
} 

//Verifica o voto opcional
else if ((idade >= 16 && idade < 18) || idade > 70) {
    alert("Voto opcional");
} 

//Avisa da obrigatoriedade do voto
else {
    alert("Voto obrigatório");
}

//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

let numero = Number(prompt("Digite um número:")); //Pergunta o número ao usuario


if(numero > 0){ //Verifica se o número é maior que 0
    if (numero % 2 === 0) { //Verifica se o número é par
        alert("Número Positivo e Par!"); //Avisa ao usuario o resultado
    } 
    else {
        alert("Número Positivo e Ímpar!");
    }
}

else if(numero < 0){ //Verifica se o número é menor que 0
    if (numero % 2 === 0) { //Verifica se o número é par
        alert("Número Negativo e Par!");
    } 
    else {
        alert("Número Negativo e Ímpar!");
    }
}

else if(numero == 0){ //Verifica se o número é igual a 0
    alert("Zero!");
    alert("Número Par!");
}

//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
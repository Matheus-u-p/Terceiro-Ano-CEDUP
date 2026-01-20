//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

window.onload = function () { //Executa ao terminar de carregar a pagina
  var total = 0; //Acumula o valor dos preços
  var precos = document.querySelectorAll("h4[data-preco]"); //Seleciona h4 que tenham data-preco

  for (var i = 0; i < precos.length; i++) { //percorre os elementos
    total += Number(precos[i].dataset.preco); //Soma o valor do atributo data-preco convertido para número ao total
  }

  document.querySelector(".valor h3:last-of-type").innerText = "R$" + total; //Atualiza o valor total
}

//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
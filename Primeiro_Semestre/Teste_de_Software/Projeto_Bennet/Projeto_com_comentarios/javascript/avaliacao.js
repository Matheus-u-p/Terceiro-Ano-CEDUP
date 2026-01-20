//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

const avaliacoes = document.querySelectorAll(".avaliacao"); //Seleciona todos os elementos com a classe "avaliacao"

avaliacoes.forEach(div => { //Para cada elemento com a classe "avaliacao"
  const nota = parseInt(div.dataset.nota); //Converte para número inteiro
  let estrelas = ""; //String para guardar estrelas
  for (let i = 0; i < 5; i++) { //Laço de 0 a 4
    estrelas += i < nota ? "⭐" : "☆"; //Menor que a nota adiciona ⭐, igual ou menor adiciona ☆
  }
  div.innerText = estrelas; //Coloca as estrelas dentro da div
});

//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
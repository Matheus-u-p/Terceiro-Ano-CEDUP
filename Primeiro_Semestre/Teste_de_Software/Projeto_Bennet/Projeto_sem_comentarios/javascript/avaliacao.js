const avaliacoes = document.querySelectorAll(".avaliacao");

avaliacoes.forEach(div => {
  const nota = parseInt(div.dataset.nota);
  let estrelas = "";
  for (let i = 0; i < 5; i++) {
    estrelas += i < nota ? "⭐" : "☆";
  }
  div.innerText = estrelas;
});
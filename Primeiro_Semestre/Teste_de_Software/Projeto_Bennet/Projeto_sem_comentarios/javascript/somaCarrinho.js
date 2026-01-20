window.onload = function () {
  var total = 0;
  var precos = document.querySelectorAll("h4[data-preco]");

  for (var i = 0; i < precos.length; i++) {
    total += Number(precos[i].dataset.preco);
  }

  document.querySelector(".valor h3:last-of-type").innerText = "R$" + total;
}
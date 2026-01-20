const botoes = document.querySelectorAll(".adicionar");
const comprar = document.querySelectorAll(".comprar");

botoes.forEach(botao => {
    botao.addEventListener("click", () => {
        alert("Produto adicionado ao carrinho!");
    });
});

comprar.forEach(botao => {
    botao.addEventListener("click", () => {
        alert("Compra realizada com sucesso!");
    });
});
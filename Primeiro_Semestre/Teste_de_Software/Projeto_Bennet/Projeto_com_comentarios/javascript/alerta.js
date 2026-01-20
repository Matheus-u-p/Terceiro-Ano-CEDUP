//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

const botoes = document.querySelectorAll(".adicionar"); //Seleciona os elementos da classe "adicionar", e armazena em "botoes"
const comprar = document.querySelectorAll(".comprar"); //Seleciona os elementos da classe "comprar", e armazena em "comprar"

botoes.forEach(botao => { //Para cada botão de adicionar ao carrinho
    botao.addEventListener("click", () => { //Adiciona um evento de clique
        alert("Produto adicionado ao carrinho!"); //Alerta
    });
});

comprar.forEach(botao => { //Para cada botão de adicionar ao carrinho
    botao.addEventListener("click", () => { //Adiciona um evento de clique
        alert("Compra realizada com sucesso!"); //Alerta
    });
});

//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
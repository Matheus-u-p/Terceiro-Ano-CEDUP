//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

const produtosCarrinho = [
  { 
    titulo: "Baixo Waldman GJJ505A FBF", 
    preco: 2274.13, 
    quantidade: 1 
  },
  { 
    titulo: "Guitarra elétrica Solar V2.6C", 
    preco: 7641.00, 
    quantidade: 1 
  },
  { 
    titulo: "Amplificador Hayonik PRO510", 
    preco: 450.00, 
    quantidade: 1 
  },
  { 
    titulo: "Pedaleira M-vave Tank-G", 
    preco: 430.00, 
    quantidade: 1 
  }
];

function renderizarCarrinho() {
  const container = document.getElementById('produtosCarrinho');
  if (!container) return;
  
  container.innerHTML = '';

  produtosCarrinho.forEach((produto, index) => {
    const subtotal = produto.preco * produto.quantidade;
    
    const div = document.createElement('div');
    div.className = 'produto';
    div.style.marginBottom = '15px';
    
    div.innerHTML = `
      <div style="text-align: left;">
        <h4 style="margin-bottom: 10px;">${produto.titulo}</h4>
        <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 10px;">
          R$ ${produto.preco.toFixed(2)} x ${produto.quantidade}
        </p>
        <p style="font-size: 16px; color: var(--accent); font-weight: bold; margin-bottom: 10px;">
          Subtotal: R$ ${subtotal.toFixed(2)}
        </p>
        <div style="display: flex; gap: 10px;">
          <button onclick="alterarQuantidade(${index}, -1)" style="flex: 1; padding: 8px; background: var(--bg-hover); border: 1px solid var(--border); color: var(--text-primary); border-radius: 5px; cursor: pointer; font-weight: 600;">-</button>
          <button onclick="alterarQuantidade(${index}, 1)" style="flex: 1; padding: 8px; background: var(--bg-hover); border: 1px solid var(--border); color: var(--text-primary); border-radius: 5px; cursor: pointer; font-weight: 600;">+</button>
          <button onclick="removerProduto(${index})" style="flex: 1; padding: 8px; background: #ef4444; border: none; color: white; border-radius: 5px; cursor: pointer; font-weight: 600;">🗑️</button>
        </div>
      </div>
    `;
    
    container.appendChild(div);
  });

  atualizarTotal();
}

function alterarQuantidade(index, valor) {
  produtosCarrinho[index].quantidade += valor;
  
  if (produtosCarrinho[index].quantidade < 1) {
    produtosCarrinho[index].quantidade = 1;
  }
  
  renderizarCarrinho();
}

function removerProduto(index) {
  produtosCarrinho.splice(index, 1);
  renderizarCarrinho();
}

function atualizarTotal() {
  let total = 0;
  let totalItens = 0;

  produtosCarrinho.forEach(produto => {
    total += produto.preco * produto.quantidade;
    totalItens += produto.quantidade;
  });

  const elementoItens = document.getElementById('totalItens');
  const elementoSubtotal = document.getElementById('subtotal');
  const elementoTotal = document.getElementById('valorTotal');

  if (elementoItens) elementoItens.innerText = totalItens;
  if (elementoSubtotal) elementoSubtotal.innerText = 'R$ ' + total.toFixed(2);
  if (elementoTotal) elementoTotal.innerText = 'R$ ' + total.toFixed(2);
}

document.addEventListener('DOMContentLoaded', function() {
  renderizarCarrinho();
});

document.addEventListener('click', function(e) {
  if (e.target.classList.contains('comprar')) {
    alert('✓ Compra realizada com sucesso!');
  }
});

//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
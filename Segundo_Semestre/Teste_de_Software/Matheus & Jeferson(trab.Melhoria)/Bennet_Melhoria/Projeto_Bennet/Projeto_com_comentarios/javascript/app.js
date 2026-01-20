//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

// ===== TEMA ESCURO/CLARO =====
const themeBtn = document.getElementById('themeBtn');
if (themeBtn) {
  const modoEscuro = localStorage.getItem('modoEscuro');
  if (modoEscuro === 'false') {
    document.body.classList.add('light-mode');
    themeBtn.textContent = '☀️';
  }

  themeBtn.addEventListener('click', () => {
    document.body.classList.toggle('light-mode');
    const isLight = document.body.classList.contains('light-mode');
    themeBtn.textContent = isLight ? '☀️' : '🌙';
    localStorage.setItem('modoEscuro', !isLight);
  });
}

// ===== BOTÃO TOPO =====
const btnTopo = document.getElementById('btnTopo');
if (btnTopo) {
  window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
      btnTopo.classList.add('show');
    } else {
      btnTopo.classList.remove('show');
    }
  });

  btnTopo.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

// ===== ALERTAS =====
document.addEventListener('click', function(e) {
  if (e.target.classList.contains('adicionar')) {
    alert('✓ Produto adicionado ao carrinho!');
  }
  if (e.target.classList.contains('comprar')) {
    alert('✓ Compra realizada com sucesso!');
  }
});

// ===== AVALIAÇÕES EM ESTRELAS =====
function renderizarAvaliacoes() {
  const avaliacoes = document.querySelectorAll('.avaliacao');
  avaliacoes.forEach(div => {
    if (div.innerText === '') {
      const nota = parseInt(div.dataset.nota) || 4;
      let estrelas = '';
      for (let i = 0; i < 5; i++) {
        estrelas += i < nota ? '⭐' : '☆';
      }
      div.innerText = estrelas;
    }
  });
}

// ===== PRODUTOS =====
const produtos = {
  violao: [
    { titulo: "Violão Queen's Bege D137515", preco: "289,90", nota: 4, desc: "Ideal para iniciantes, som versátil", img: "../../img/img_violao/Queens_bege.webp" },
    { titulo: "VIOLÃO PHOENIX ACUSTICO CLASSICO", preco: "519,00", nota: 4, desc: "Qualidade profissional, som corpudo", img: "../../img/img_violao/phoenix_Preto.webp" },
    { titulo: "Violão Clássico Yamaha C45", preco: "965,20", nota: 4, desc: "Padrão entre violões clássicos", img: "../../img/img_violao/VIOLAO-YAMAHA-C45_IMG2.webp" },
    { titulo: "Violão Martin Eletroacústico D-28", preco: "43.641,00", nota: 4, desc: "Instrumento icônico de alta qualidade", img: "../../img/img_violao/martin_D28.webp" },
  ],
  guitarra: [
    { titulo: "Guitarra Aria Pro II STG-Mini", preco: "1.099,90", nota: 4, desc: "Compacta e poderosa, ideal para rock", img: "../../img/img_guitarra/aria_pro_II.webp" },
    { titulo: "Guitarra elétrica Solar V2.6C", preco: "7.641,00", nota: 4, desc: "Profissional para palco e estúdio", img: "../../img/img_guitarra/Solar_V2.6C.webp" },
    { titulo: "GM227N Guitarra Michael Strato", preco: "1.099,00", nota: 4, desc: "Versátil com som de alta qualidade", img: "../../img/img_guitarra/GM227N.webp" },
    { titulo: "Guitarra Tagima TG-520 Stratocaster", preco: "1.088,10", nota: 4, desc: "Som brilhante e confortável", img: "../../img/img_guitarra/TG-520.webp" },
  ],
  contra: [
    { titulo: "Contrabaixo Tagima Millenium 5C", preco: "1.937", nota: 4, desc: "Qualidade Tagima, 5 cordas", img: "../../img/img_contra/contrabaixo-tagima-millenium-5-cordas-nt-natural.webp" },
    { titulo: "Contra Baixo Malibu Passivo", preco: "863,47", nota: 4, desc: "Clássico jazz bass e precision", img: "../../img/img_contra/contra-baixo-4-cordas-malibu-passivo-jazz-bass-e-precision.webp" },
    { titulo: "Contrabaixo Tagima TJB-4S", preco: "1.746,16", nota: 4, desc: "Profissional e versátil", img: "../../img/img_contra/tjb-4s.webp" },
    { titulo: "Baixo Waldman GJJ505A FBF", preco: "2.274,13", nota: 4, desc: "Premium com tecnologia avançada", img: "../../img/img_contra/waldman.webp" },
  ],
  bateria: [
    { titulo: "Bateria Premium DX722 WR Vinho", preco: "2.699,95", nota: 4, desc: "Qualidade superior com pratos", img: "../../img/img_bateria/bateria_Dx722.webp" },
    { titulo: "Bateria Eletrônica PB-350 Revas", preco: "1.259,48", nota: 4, desc: "Portátil e versátil para estudos", img: "../../img/img_bateria/eletronica_pb350.webp" },
    { titulo: "Roland VAD716 Gloss Ebony", preco: "75.599,10", nota: 4, desc: "Flagship com tecnologia Roland", img: "../../img/img_bateria/roland_vad716.png" },
    { titulo: "Bateria Nagano Garage Fusion 20", preco: "4.372", nota: 4, desc: "Qualidade profissional", img: "../../img/img_bateria/nagano_garage.webp" },
  ],
  pedaleira: [
    { titulo: "Pedaleira M-vave Tank-G", preco: "430", nota: 4, desc: "Portátil e versátil para guitarra", img: "../../img/img_pedaleira/m_vave.webp" },
    { titulo: "Pedaleira Fender Tone Master PRO", preco: "20.999,00", nota: 4, desc: "100+ amplificadores e efeitos", img: "../../img/img_pedaleira/fender_tone_master.webp" },
    { titulo: "Pedal Cuvave Cube Baby", preco: "199", nota: 4, desc: "Compacto e poderoso", img: "../../img/img_pedaleira/cuvave_cube_baby.webp" },
    { titulo: "Pedaleira Caline Ragnarok", preco: "559,90", nota: 4, desc: "Delay e reverb profissional", img: "../../img/img_pedaleira/caline_ragnarok.webp" },
  ],
  audio: [
    { titulo: "Combo Laney AH80 Multi-instrumentos", preco: "3.655,00", nota: 4, desc: "3 canais para diversos instrumentos", img: "../../img/img_audio/kit_larney.webp" },
    { titulo: "Microfone Dinâmico M-58 Profissional", preco: "97,43", nota: 4, desc: "Som profissional de qualidade", img: "../../img/img_audio/microfone.webp" },
    { titulo: "Amplificador Hayonik PRO510", preco: "450,00", nota: 4, desc: "Leve, compacto e versátil", img: "../../img/img_audio/amplificador.webp" },
    { titulo: "Interface de Áudio USB", preco: "110,00", nota: 4, desc: "Qualidade 16 bits/48 kHz", img: "../../img/img_audio/interface_de_audio.webp" },
  ]
};

function renderizarProdutos(categoria = 'todos') {
  const grid = document.getElementById('produtosGrid');
  if (!grid) return;

  const loading = document.getElementById('loading');
  if (loading) loading.classList.add('active');

  setTimeout(() => {
    grid.innerHTML = '';
    let produtosParaMostrar = [];
    
    if (categoria === 'todos') {
      Object.values(produtos).forEach(arr => produtosParaMostrar.push(...arr));
    } else {
      produtosParaMostrar = produtos[categoria] || [];
    }

    produtosParaMostrar.forEach(prod => {
      const div = document.createElement('div');
      div.className = 'produto';
      
      div.innerHTML = `
        <h2>${prod.titulo}</h2>
        <img src="${prod.img}" alt="${prod.titulo}">
        <p>${prod.desc}</p>
        <h4>R$ ${prod.preco}</h4>
        <div class="avaliacao" data-nota="${prod.nota}"></div>
        <button class="adicionar">Adicionar ao Carrinho</button>
      `;

      div.addEventListener('click', function(e) {
        if (!e.target.classList.contains('adicionar')) {
          this.classList.add('clicked');
          setTimeout(() => this.classList.remove('clicked'), 600);
        }
      });

      grid.appendChild(div);
    });

    if (loading) loading.classList.remove('active');
    renderizarAvaliacoes();
  }, 300);
}

document.addEventListener('DOMContentLoaded', function() {
  const grid = document.getElementById('produtosGrid');
  
  if (grid) {
    const navBtns = document.querySelectorAll('.nav-btn');
    
    navBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        navBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        renderizarProdutos(this.dataset.categoria);
      });
    });

    renderizarProdutos('todos');
  }

  renderizarAvaliacoes();
});

//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
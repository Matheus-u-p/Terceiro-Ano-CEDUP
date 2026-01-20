function verificarSenha() {
  const emailCorreto = "teste@gmail.com";
  const senhaCorreta = "12345";

  const emailDigitado = document.getElementById("email").value;
  const senhaDigitada = document.getElementById("senha").value;
  const mensagem = document.getElementById("mensagem");

  if (senhaDigitada === senhaCorreta && emailDigitado === emailCorreto) {
    mensagem.innerText = "✓ Login correto! Redirecionando...";
    mensagem.style.color = "#10b981";
    
    setTimeout(() => {
      window.location.href = "home.html";
    }, 1500);
  } else {
    mensagem.innerText = "✗ Email ou senha incorretos. Tente novamente.";
    mensagem.style.color = "#ef4444";
  }
}

document.addEventListener('DOMContentLoaded', function() {
  const senhaInput = document.getElementById('senha');
  
  if (senhaInput) {
    senhaInput.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        verificarSenha();
      }
    });
  }
});
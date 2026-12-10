<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rodapé</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Inter, Arial, sans-serif; min-height: 100vh; display: flex; flex-direction: column; justify-content: flex-end; }
    footer { color: #fff; }
    .onda { display: block; width: 100%; height: 70px; fill: #4472c4; }
    .conteudo { background: #4472c4; display: grid; grid-template-columns: repeat(5, auto); justify-content: space-between; align-items: center; gap: 32px; padding: 0 4% 20px; }
    h3 { font-size: 1rem; margin-bottom: 10px; }
    p, a { color: #fff; text-decoration: none; line-height: 1.8; font-size: .95rem; }
    a:hover { text-decoration: underline; }
    address { font-style: normal; }
    .marca { text-align: center; }
    .marca h2 { font-size: 1.4rem; font-weight: 400; }
    .marca img { height: 80px; margin: 12px 0; }
    .redes { display: flex; gap: 20px; }
    .redes a { font-size: 2.5rem; line-height: 1; }
    @media (max-width: 900px) {
      .conteudo { grid-template-columns: 1fr; justify-items: center; text-align: center; }
      .marca { order: -1; }
    }
  </style>
</head>
<body>
  <footer>
    <svg class="onda" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0 60 C150 20 280 15 430 35 S700 80 900 55 S1180 5 1310 30 S1410 60 1440 70 V100 H0 Z"/>
    </svg>

    <div class="conteudo">
      <div>
        <h3>Atendimento</h3>
        <p>8h às 12h e das 13h às 17h</p>
      </div>

      <nav>
        <h3>Institucional</h3>
        <a href="#">Sobre nós</a><br>
        <a href="#">Política de Privacidade</a>
      </nav>

      <div class="marca">
        <h2><strong>LOREM</strong><br>PREFEITURA MUNICIPAL</h2>
        <img src="logo.svg" alt="Logo da prefeitura">
        <p>Desenvolvido por Alunos Senac</p>
      </div>

      <div>
        <h3>Redes Sociais</h3>
        <div class="redes">
          <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
          <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        </div>
      </div>

      <address>
        <h3>Contato</h3>
        <a href="tel:+5588991234567">(88) 99123-4567</a><br>
        <a href="mailto:empresa@gmail.com">empresa@gmail.com</a>
      </address>
    </div>
  </footer>
</body>
</html>
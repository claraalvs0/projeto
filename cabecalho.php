 <?php
 if(session_status() === PHP_SESSION_NONE) {
    session_start();
 }
 //   session_destroy();
 ?>
<header class="bg-prefeitura text-white py-3">
    <div class="container d-flex justify-content-between align-items-center" style="max-width: 1100px;">
      
      <!-- Lado Esquerdo: Ícone do Arco de Sobral + Textos -->
      <div class="d-flex align-items-center gap-3">
        <svg width="44" height="50" viewBox="0 0 60 68" fill="none" xmlns="http://w3.org">
          <path d="M28 3.5H32L31 8.5H29L28 3.5Z" fill="#FFFFFF"/>
          <path d="M30 3C30.8284 3 31.5 2.32843 31.5 1.5C31.5 0.671573 30.8284 0 30 0C29.1716 0 28.5 0.671573 28.5 1.5C28.5 2.32843 29.1716 3 30 3Z" fill="#FFFFFF"/>
          <path d="M56 9.5H4C3.44772 9.5 3 9.94772 3 10.5V14.5C3 15.0523 3.44772 15.5 4 15.5H56C56.5523 15.5 57 15.0523 57 14.5V10.5C57 9.94772 56.5523 9.5 56 9.5Z" fill="#FFFFFF"/>
          <path d="M58.5 15.5H1.5C1.22386 15.5 1 15.7239 1 16V18C1 18.2761 1.22386 18.5 1.5 18.5H58.5C58.7761 18.5 59 18.2761 59 18V16C59 15.7239 58.7761 15.5 58.5 15.5Z" fill="#FFFFFF"/>
          <path d="M3 18.5H30H57V63.5H49V36.5C49 32.5 45 32.5 45 36.5V63.5H39V30.5C39 22.5 21 22.5 21 30.5V63.5H15V36.5C15 32.5 11 32.5 11 36.5V63.5H3V18.5Z" fill="#FFFFFF"/>
          <path d="M59 63.5H1C0.447715 63.5 0 63.9477 0 64.5V66.5C0 67.0523 0.447715 67.5 1 67.5H59C59.5523 67.5 60 67.0523 60 66.5V64.5C60 63.9477 59.5523 63.5 59 63.5Z" fill="#FFFFFF"/>
        </svg>

        <!-- Textos SOBRAL / LOREM IPSUM -->
        <div class="lh-1">
          <strong class="d-block fs-4 fw-bold">SOBRAL</strong>
          <span class="d-block fs-6 fw-light text-white-50" style="letter-spacing: 1px;">LOREM IPSUM</span>
        </div>
      </div>

      <!-- Lado Direito: Acessibilidade + Botão Entrar -->
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-link text-white text-decoration-none p-0 fs-5" title="Aumentar fonte">A+</button>
        <button type="button" class="btn btn-link text-white text-decoration-none p-0 fs-5" title="Diminuir fonte">A-</button>

        <!-- Ícone de Alto Contraste -->
        <button type="button" class="btn btn-link text-white p-0 d-flex align-items-center" title="Alto contraste">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://w3.org">
            <circle cx="12" cy="12" r="10" stroke="#FFFFFF" stroke-width="2"/>
            <path d="M12 2A10 10 0 0 1 12 22V2Z" fill="#FFFFFF"/>
          </svg>
        </button>

<ul class="navbar-nav ms-auto align-items-center">
  <?php if(isset($_SESSION['id_usuario']) && $_SESSION['perfil'] == 'Cidadao') { ?>
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
         href="#" role="button">
          <i class="fa-solid fa-circle-user"></i>
          <?php echo $_SESSION['nome']; ?>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="#">Perfil</a></li>
          <li><a class="dropdown-item" href="#">Sair</a></li>
      </ul>
    </li>
  <?php } else { ?>
    <li class="nav-item">
      <a href="login.html.php" class="btn btn-entrar px-4 py-1 ms-1">Entrar</a>
    </li>
  <?php } ?>
</ul>
    </div>
    </div>
  </header>



<nav class="navbar navbar-expand-lg bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
        

    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
     <!---A partir daqui é BARRA DE NAV -->
    <div class="container" style="max-width: 1100px;">  
    <ul class="nav justify-content-center gap-2 gap-md-4 py-2">
        <li class="nav-item"><a class="nav-link fw-bold text-dark" href="index.php">Início</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="reclamacoes.html.php">Reclamações</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#">Sugestões</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#">Acompanhar Solicitações</a></li>
      </ul>
      <!----- finaliza -->
      
    </div>
  </div>
</nav>   
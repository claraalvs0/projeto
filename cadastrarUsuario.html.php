<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once("head.php") ?>
</head>

<!--- Nav  -->
<body class="d-flex flex-column min-vh-100">
<?php require_once("cabecalho.php") ?>
<!-- final da Nav -->

<!--- parte inicial do formulário daqui    -->
<main class="container my-4 flex-grow-1" style="max-width: 1100px;">
<div class="container">
        <div class="card mt-5 p-3 mb-5">
          <h2 class="text-center">CADASTRE-SE AQUI</h2>
            <form action="cadastrarUsuario.php" method="POST">

<!--alteração -->
                
                <div class="mb-3">
                     <label for="Nome" class="form-label">Nome</label>
                    <input type="text" class="form-control" id="Nome" aria-describedby="Nome"
                     placeholder="Seu nome" name="Nome">
                </div>
                
                <div class="mb-3">
                     <label for="CPF" class="form-label">CPF</label>
                    <input type="text" class="form-control" id="CPF" aria-describedby="CPF"
                     placeholder="000.000.000-00" name="CPF">
                </div>
                
                <div class="mb-3">
                     <label for="E-mail" class="form-label">E-mail</label>
                    <input type="text" class="form-control" id="E-mail" aria-describedby="E-mail"
                     placeholder="seu@email.com" name="E-mail">
                </div>
                
                <div class="mb-3">
                     <label for="Senha" class="form-label">Senha</label>
                    <input type="text" class="form-control" id="Senha" aria-describedby="Senha"
                     placeholder="Mínimo 8 caracteres" name="Senha">
                </div>
                <div class="mb-3">
                     <label for="ConfirmarSenha" class="form-label">Confirmar senha</label>
                    <input type="text" class="form-control" id="ConfirmarSenha" aria-describedby="ConfirmarSenha"
                     placeholder="Confirme sua senha" name="ConfirmarSenha">
                </div>
                
                    
<!-- fim da alteração -->                    
                
                <div class="mb-3 form-check-center" style="text-align: center;">
                        <input type="checkbox" class="form-check-input" id="exampleCheck1" required checked>
                        <label class="form-check-label" for="exampleCheck1">Concordo com os Termos de Uso e a Política de Privacidade</label>
                </div>
                <div class="mb-3 form-check-center" style="text-align: center;">
                        <input type="checkbox" class="form-check-input" id="Notificacao" name="Notificacao" required>
                        <label class="form-check-label" for="Notificacao">Concordo em receber notificações por e-mail.</label>
                </div>
                    
              
                
                <button type="submit" class="btn btn-primary" style="display: block; margin: 0 auto;">Cadastrar</button>
            </form>
      </div>    
</div>
</main>
 <!--- até aqui -->
 <footer>
    <?php require_once("rodape.php") ?>
</footer>
</body>
</html>
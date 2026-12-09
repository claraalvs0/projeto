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
        <div class="card mt-5 p-3">
          <h2 class="text-center">LOGIN</h2>
            <form action="login.php" method="POST">               
                <div class="mb-3">
                     <label for="E-mail" class="form-label">E-mail</label>
                    <input type="text" class="form-control" id="Assunto" aria-describedby="E-mail"
                     placeholder="seu@email.com" name="E-mail">
                </div>
                
               
                <div class="mb-3">
                     <label for="Senha" class="form-label">Senha</label>
                    <input type="text" class="form-control" id="Senha" aria-describedby="Senha"
                     placeholder="Digite sua senha" name="Senha">
                </div>
                                        
                 <div class="mb-3">
                    <label for="TipoUsuario" class="form-label">Tipo de Usuário</label>
                    <select class="form-select" id="TipoUsuario" aria-label="TipoUsuario" name="TipoUsuario">
                        <option value="Cidadao">Cidadão</option>
                        <option value="Servidor">Servidor</option>
                    </select>
                </div>
                <div class="text-center">
                    <a href="#">Esqueci minha senha</a>
                </div> 
                <div class="text-center">
                    <a href="cadastrarUsuario.html.php">Cadastre-se</a>
                </div>
                <button type="submit" class="btn btn-primary" style="display: block; margin: 0 auto;">Enviar</button>
            </form>
      </div>    
</div>
</main>
 <footer>
    <?php require_once("rodape.php") ?>
</footer>
</body>
</html>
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
          <h2 class="text-center">Queremos ouvir você</h2>
            <form action="reclamacoes.php" method="POST" enctype="multipart/form-data">

<!--alteração -->
                <div class="mb-3">
                    <label for="Categoria" class="form-label">Categoria</label>
                    <select class="form-select" id="Categoria" aria-label="Categoria" name="Categoria">
                        <option value="Água">Água</option>
                        <option value="Educação">Educação</option>
                        <option value="Iluminação Pública">Iluminação Pública</option>
                        <option value="Limpeza Pública">Limpeza Pública</option>
                        <option value="Saúde">Saúde</option>
                    </select>
                </div>
                <div class="mb-3">
                     <label for="Assunto" class="form-label">Assunto</label>
                    <input type="text" class="form-control" id="Assunto" aria-describedby="Assunto"
                     placeholder="Ex: Buraco na pista, poste apagado, lixo acumulado" name="Assunto">
                </div>
                <div class="mb-3">
                     <label for="Descrição" class="form-label">Descrição</label>
                     <textarea class="form-control" id="Descrição" rows="3" placeholder="Descreva o problema com detalhes (tamanho, há quanto tempo ocorre, riscos..." name="Descricao"></textarea>
                </div>
                <div class="mb-3">
                     <label for="Sugestão" class="form-label">Sugestão</label>
                     <textarea class="form-control" id="Sugestão" rows="3" placeholder="Opcional" name="Sugestao"></textarea>
                </div>
                <div class="mb-3">
                     <label for="Bairro" class="form-label">Bairro</label>
                    <input type="text" class="form-control" id="Bairro" aria-describedby="Bairro"
                     placeholder="Ex: Centro" name="Bairro">
                </div>
                <div class="mb-3">
                     <label for="Rua" class="form-label">Rua</label>
                    <input type="text" class="form-control" id="Rua" aria-describedby="Rua"
                     placeholder="Ex: Rua Coronel José Saboia" name="Rua">
                </div>
                <div class="mb-3">
                     <label for="Complemento" class="form-label">Complemento</label>
                     <textarea class="form-control" id="Complemento" rows="3" placeholder="Opcional" name="Complemento"></textarea>
                </div>
                    
<!-- fim da alteração -->                    
                <div class="mb-3">
                    <label for="Foto" class="form-label">Foto</label>
                    <input type="file" class="form-control" id="Foto" aria-describedby="Foto" name="Foto" accept="image/*">
                </div>
                <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
                        <label class="form-check-label" for="exampleCheck1">Concordo com os Termos de Uso e a Política de Privacidade</label>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
                        <label class="form-check-label" for="exampleCheck1">Confirmo que todas as informações são verídicas</label>
                    </div>
              
                <div class="mb-3"> 
                  <input type="radio" class="form-check-input" name="Tipo" id="Identificada" value="Identificada" checked>
                  <label class="form-check-label" for="Identificada">Reclamação Identificada</label>                
                  <input type="radio" class="form-check-input" style="margin-left: 20px;" name="Tipo" id="Anônima" value="Anônima">    
                  <label for="Anônima" class="form-check-label">Reclamação Anônima</label>
                </div>
                <button type="submit" class="btn btn-primary" style="display: block; margin: 0 auto;">Enviar</button>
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
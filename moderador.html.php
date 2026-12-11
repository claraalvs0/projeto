<?php 
require_once("conexao.php");
$sql = "SELECT * FROM tb_reclamacoesa";
$comando = $conn->prepare($sql);
$comando->execute();
$reclamacoesa = $comando->fetchAll(PDO::FETCH_ASSOC); 
?>



<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php require_once("head.php") ?>
</head>

<body class="d-flex flex-column min-vh-100">

<!-- Cabeçalho -->
<?php require_once("cabecalho.php") ?>

<!-- Conteúdo principal -->
<main class="container my-4 flex-grow-1" style="max-width: 1100px;">
    <div class="card mt-5 p-3 mb-5">
        <h2 class="text-center">GERENCIAMENTO DE SOLICITAÇÕES</h2>

        <form action="" method="GET">
    <div class="row mb-3">
        <div class="col-md-12">
            <label for="categoria" class="form-label">Categoria</label>
            <select class="form-select" id="categoria" name="categoria">
                <option value="">Selecione</option>
                <option value="Cidadao">Cidadão</option>
                <option value="Servidor">Servidor</option>
            </select>
        </div>
    </div>

        <div class="row align-items-end g-3">
        <div class="col-md-4">
            <label for="dataInicio" class="form-label">Data inicial</label>
            <input type="date" class="form-control" id="dataInicio" name="dataInicio" readonly>
        </div>

        <div class="col-md-4">
            <label for="dataFinal" class="form-label">Data final</label>
            <input type="date" class="form-control" id="dataFinal" name="dataFinal" readonly>
        </div>

        <div class="col-md-4">
            <button type="submit" class="btn btn-prefeitura w-100">Filtrar</button>
        </div>
    </div>
    
<div class="container">
    <div class="row d-flex justify-content-around">
        <div class="card-body">
        <h3 class="card-title text-teste mb-3 ">Solicitações</h3>
            <table class="table table-bordered text-center align-middle tabela-solicitacoes">
                <thread>
                    <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Categoria</th>
                    <th scope="col">Assunto</th>
                    <th scope="col">Status</th>
                    <th scope="col">Acompanhar</th>
</thread>
<tbody>
<?php foreach($reclamacoesa as $r): ?>
    <tr>
        <th scope="row"><?= $r['id.Reclamacao'] ?></th>
        <td scope="row"><?= $r['categoria'] ?></td>
        <td><?= $r['assunto'] ?></td>
        <td><?= $r['status'] ?></td>
        <td>
            <button class="btn btn-prefeitura" type="button" onclick="acompanhar(this)"
            data-id="<?= $r['id.Reclamacao'] ?>" data-categoria="<?= $r['categoria']?>"
            data-assunto="<?= $r['assunto'] ?>" data-descricao="<?= $r['descricao']?>"
            data-sugestao="<?= $r['sugestao']?>" data-protocolo="<?= $r['protocolo']?>"
            data-bairro="<?= $r['bairro'] ?>" data-rua="<?= $r['rua']?>"
            data-complemento="<?= $r['complemento'] ?>" data-foto="<?= $r['foto']?>"
            data-inicio="<?= $r['dataInicial'] ?>" data-fim="<?= $r['dataFinal']?>"
            data-status="<?= $r['status']?>">
                <i class="fas fa-search"></i>
            </button>
        </td>
        </tr>
        <?php endforeach;?>
        <?php if (empty($reclamacoesa)): ?>
            <tr>
                <td colspan="6" class="text-center">
                    Nenhuma solicitação encontrada.
                </td>
            </tr>
        <?php endif; ?>    
</tbody>
</table>
</form>
    </div>
    
</main>

<!-- Rodapé -->
<?php require_once("rodape.php") ?>
<div class="modal" tabindex="-1" id="modalAcompanhar">
  
<div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="">
        <h5 class="modal-title w-100 text-center">ENCAMINHAMENTO DE  SOLICITAÇÕES</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="moderador.php" method="POST" enctype="multipart/form-data">
                 <div class="mb-3">
                     <label for="Protocolo" class="form-label">Protocolo</label>
                    <input type="text" class="form-control" id="Protocolo" aria-describedby="Protocolo"
                     name="Protocolo" readonly>
                </div>        
                <div class="row align-items-end g-3">
                <div class="col-md-4">
                    <label for="dataInicial" class="form-label">Data inicial</label>
                    <input type="date" class="form-control" id="dataInicial" name="dataInicial" readonly>
                </div>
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
                     name="Assunto" readonly>
                </div>
                <div class="mb-3">
                     <label for="Descrição" class="form-label">Descrição</label>
                     <textarea class="form-control" id="Descrição" rows="3" name="Descricao" readonly></textarea>
                </div>
                <div class="mb-3">
                     <label for="Sugestão" class="form-label">Sugestão</label>
                     <textarea class="form-control" id="Sugestão" rows="3"  name="Sugestao" readonly></textarea>
                </div>
                <div class="mb-3">
                     <label for="Bairro" class="form-label">Bairro</label>
                    <input type="text" class="form-control" id="Bairro" aria-describedby="Bairro"
                     name="Bairro" readonly>
                </div>
                <div class="mb-3">
                     <label for="Rua" class="form-label">Rua</label>
                    <input type="text" class="form-control" id="Rua" aria-describedby="Rua"
                     name="Rua" readonly>
                </div>
                <div class="mb-3">
                     <label for="Complemento" class="form-label">Complemento</label>
                     <textarea class="form-control" id="Complemento" rows="3" name="Complemento" readonly></textarea>
                </div>
                    
<!-- fim da alteração -->                    
                <div class="mb-3">
                    <label for="Foto" class="form-label">Foto</label>
                    <div id="fotoContainer"></div>
                </div>  
                <div class="mb-3">
                     <label for="Resposta" class="form-label">Resposta</label>
                     <textarea class="form-control" id="Resposta" rows="3" name="Resposta"></textarea>
                </div>
                <div class="mb-3">                                  
                  <input type="radio" class="form-check-input" name="Status" id="Encaminhado" value="Encaminhado" checked>    
                  <label for="Encaminhado" class="form-check-label">Encaminhado</label>
                  <input type="radio" class="form-check-input" style="margin-left: 20px;" name="Status" id="Cancelado" value="Cancelado" >
                  <label class="form-check-label" for="Cancelado">Cancelado</label>
                </div>           
                <button type="submit" class="btn btn-primary" style="display: block; margin: 0 auto;">Salvar</button>
            </form>
      </div>
      
    </div>
  </div>
</div>
<script>
    function acompanhar(botao){
        const dados = botao.dataset;
        document.getElementById("Protocolo").value = dados.protocolo;
        document.getElementById("dataInicial").value = dados.inicio.substring(0,10);
        document.getElementById("Categoria").value = dados.categoria;
        document.getElementById("Assunto").value = dados.assunto;
        document.getElementById("Descrição").value = dados.descricao;
        document.getElementById("Sugestão").value = dados.sugestao;
        document.getElementById("Bairro").value = dados.bairro;
        document.getElementById("Rua").value = dados.rua;
        document.getElementById("Complemento").value = dados.complemento;        
        
        //document.getElementById("Fim").value = dados.fim;
        const fotoContainer = document.getElementById("fotoContainer");

        if(dados.foto){
            fotoContainer.innerHTML = ` <img src="./fotos/${dados.foto}"
            class="img-fluid rounded"
            style="max-height: 250px;">`;
        }
        else{
            fotoContainer.innerHTML = "Nenhuma foto disponível.";
        }

        const elemento = document.getElementById("modalAcompanhar");
        const modal = bootstrap.Modal.getOrCreateInstance(elemento);
        modal.show();
    }
    </script>
</body>
</html>
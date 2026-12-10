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
            <input type="date" class="form-control" id="dataInicio" name="dataInicio">
        </div>

        <div class="col-md-4">
            <label for="dataFinal" class="form-label">Data final</label>
            <input type="date" class="form-control" id="dataFinal" name="dataFinal">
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
            data-assunto="<?= $r['assunto'] ?>" data-sugestao="<?= $r['sugestao']?>"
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
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Modal body text goes here.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
<script>
    function acompanhar(botao){
        const elemento = document.getElementById("modalAcompanhar");
        const modal = bootstrap.Modal.getOrCreateInstance(elemento);
        modal.show();
    }
    </script>
</body>
</html>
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
            <div class="row align-items-end">
                <div class="col-md-9">
                    <label for="categoria" class="form-label">Categoria</label>
                    <select class="form-select" id="categoria" name="categoria">
                        <option value="">Selecione</option>
                        <option value="Cidadao">Cidadão</option>
                        <option value="Servidor">Servidor</option>
                    </select>
                </div>

                <div class="col-md-3 mt-3 mt-md-0">
                    <button type="submit" class="btn btn-prefeitura w-100">Filtrar</button>
                </div>
            </div>
            <div class="row align-items-end g-3">
        <div class="col-md-4 mb-3">
            <label for="data_inicio" class="form-label">Data Início</label>
            <input type="date" class="form-control" id="data_inicio" name="data_inicio">
        </div>

        <div class="col-md-4 ">
            <label for="data_fim" class="form-label">Data Final</label>
            <input type="date" class="form-control" id="data_fim" name="data_fim">
        </div>

         <div class="col-md-3 mt-3 mt-md-0">
                    <button type="submit" class="btn btn-prefeitura w-100">Filtrar</button>
        </div>
        </div>
        </form>
    </div>
    
</main>

<!-- Rodapé -->
<?php require_once("rodape.php") ?>

</body>
</html>
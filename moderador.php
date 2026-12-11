<?php
$categoria = $_POST["Categoria"];
$status = $_POST["Status"];
require_once("conexao.php");

$sql = "UPDATE tb_reclamacoesa SET
categoria = :categoria,
status:status
WHERE id.Reclamacao"

$comando = $conn->prepare($sql);
$comando->execute([
    ':id.Reclamacao' => $id.Reclamacao,
    ':categoria'     => $categoria,
    ':status'        => $status
]);




?>
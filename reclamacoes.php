<?php
$Categoria = $_POST["Categoria"];
$Assunto = $_POST["Assunto"];
$Descricao = $_POST["Descricao"];
$Sugestao = $_POST["Sugestao"];
$Bairro = $_POST["Bairro"];
$Rua = $_POST["Rua"];
$Complemento = $_POST["Complemento"];
$Foto = $_FILES["Foto"];
$Tipo = $_POST["Tipo"];

$nomeOriginal = $Foto['name'];
$caminhoTermporario = $Foto['tmp_name'];

$extensao = pathinfo($nomeOriginal, PATHINFO_EXTENSION);
$nomeFoto = uniqid() . "." . $extensao;
$pasta = "fotos/";
$caminhoFoto = $pasta . $nomeFoto;
move_uploaded_file($caminhoTermporario, $caminhoFoto);

    //Conexão com o Banco de Dados
    $host = "localhost";
    $banco = "bd_site";
    $usuario = "root";
    $Senha = "";

    //TRY - TENTAR REALIZAR ESSE CONJUNTO DE CÓDIGO
    try{
        $conn = new PDO(
            "mysql:host=$host;dbname=$banco;charset=utf8mb4",
            $usuario,
            $Senha
        );        
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch (PDOException $e){
        //O CATCH É ACIONADO CASO TENHA ALGUM ERRO NO TRY
        //EXIBE A MENSAGEM DE ERRO
        die("Erro na conexão: " . $e->getMessage());
    }

    $sql = "INSERT INTO tb_reclamacoesa (protocolo, senha, categoria, assunto, descricao, sugestao, bairro, rua, complemento, foto, dataFinal, status)
            VALUES (:protocolo, :senha, :categoria, :assunto, :descricao, :sugestao, :bairro, :rua, :complemento, :foto, :dataFinal, :status);";

    $comando = $conn->prepare($sql);

    $sql = "SELECT MAX(protocolo) AS maior_protocolo FROM tb_reclamacoesa";
    $pesquisa = $conn->prepare($sql);
    $pesquisa->execute();
    $resposta = $pesquisa->fetch(PDO::FETCH_ASSOC);
    $maiorProtocolo = $resposta['maior_protocolo'];
    $maiorProtocolo++;
    $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $Senha = '';
    for($i = 0; $i < 8; $i++){
        $Senha = $Senha . $caracteres[random_int(0, strlen($caracteres) - 1)];
    }

    $comando->execute([
        ':protocolo' => $maiorProtocolo,
        ':senha' => $Senha,
        ':categoria' => $Categoria,
        ':assunto' => $Assunto,
        ':descricao' => $Descricao,
        ':sugestao' => $Sugestao,
        ':bairro' => $Bairro,
        ':rua' => $Rua,
        ':complemento' => $Complemento,
        ':foto' => $nomeFoto,
        ':dataFinal' => NULL,
        ':status' => 'Iniciada'
    ]);
    echo "Reclamação cadastrada com sucesso!";


?>
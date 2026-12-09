<?php
//Conexão com o Banco de Dados
    $host = "localhost";
    $banco = "bd_site";
    $usuario = "root";
    $senha = "";

    //TRY - TENTAR REALIZAR ESSE CONJUNTO DE CÓDIGO
    try{
        $conn = new PDO(
            "mysql:host=$host;dbname=$banco;charset=utf8mb4",
            $usuario,
            $senha
        );        
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch (PDOException $e){
        //O CATCH É ACIONADO CASO TENHA ALGUM ERRO NO TRY
        //EXIBE A MENSAGEM DE ERRO
        die("Erro na conexão: " . $e->getMessage());
    }
?>
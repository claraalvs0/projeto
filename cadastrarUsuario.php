<?php
$nome = $_POST["Nome"];
$cpf = $_POST["CPF"];
$email = $_POST["E-mail"];
$senha = $_POST["Senha"];
$confirmarSenha = $_POST["ConfirmarSenha"];
$notificacao = $_POST["Notificacao"];

if(isset($_POST["Notificacao"])){
    $notificacao = TRUE;
}
else{
    $notificacao = FALSE;   
}

if($senha == $confirmarSenha){
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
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
        echo "conectado";
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch (PDOException $e){
        //O CATCH É ACIONADO CASO TENHA ALGUM ERRO NO TRY
        //EXIBE A MENSAGEM DE ERRO
        die("Erro na conexão: " . $e->getMessage());
    }

    $sql = "INSERT INTO tb_usuarios (nome, cpf, email, senha, notificacao) VALUES
    (:nome, :cpf, :email, :senha, :notificacao);";

    $comando = $conn->prepare($sql);

    $comando->execute([
        ':nome' => $nome,
        ':cpf' => $cpf,
        ':email' => $email,
        ':senha' => $senhaHash,
        ':notificacao' => $notificacao
    ]);

}





     
?>
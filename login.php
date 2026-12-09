<?php 
$email = $_POST["E-mail"];
$Senha = $_POST["Senha"];
$tipo = $_POST["TipoUsuario"];

if($tipo == "Cidadao"){
    require_once("conexao.php");
    $sql = "SELECT id_usuario, nome, email, senha FROM tb_usuarios WHERE email = :email";
    $comando = $conn->prepare($sql);
    $comando->execute([
        ':email' => $email        
    ]);
    $usuario = $comando->fetch(PDO::FETCH_ASSOC);  
    if($usuario && password_verify($Senha, $usuario['senha'])){
        session_start();
        $_SESSION['perfil'] = "Cidadao";
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nome'] = $usuario['nome'];
        header("Location:index.php");
    }
}
if($tipo == "Servidor") {
    
    require_once("conexao.php");
    $sql = "SELECT * FROM tb_servidores WHERE email = :email";
    $comando = $conn->prepare($sql);
    $comando->execute([
        ':email' => $email        
    ]);
    $usuario = $comando->fetch(PDO::FETCH_ASSOC); 
   
    if($usuario && password_verify($Senha, $usuario['senha'])){
         echo "oi"; 
        session_start();
        $_SESSION['perfil'] = "Servidor";
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['categoria'] = $usuario['categoria'];
        if($usuario['categoria'] == "Moderador"){
            header("Location:moderador.html.php");
        }
    }
}

?>
<?php
require "Usuario.class.php";
$usuario = new Usuario();
$usuario->conecta();
$conn = $usuario->conecta();

if($conn){
    if(isset($_POST['nome'])){
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        
        $user = $usuario -> checkUser($email);

        if($user){
            $user = $usuario->checkPass($email,$senha);
            $_SESSION["nome"] = $nome;
            header("Location: index.php");
        } else{
            echo "senha incorreta";
        }
   }

} else{
    echo "banco indisponivel, Tente mais tarde";
}
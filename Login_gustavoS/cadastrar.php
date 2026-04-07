<?php
session_start();

require "Usuario.class.php";
$usuario = new Usuario();

if(isset($_POST["nome"])){
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $conn = $usuario->conecta();
    if($conn){
        $user = $usuario->checkUser($email);
        if( !$user ){
            $user = $usuario->checkUser($email);
            if($user){
                $_SESSION['nome'] = $nome;
                header("Location:home.php");
            }else{
                echo "Usuario não cadastrado";
            }
        }else{
            echo "Usuario ja exixte";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Cadastro de usuarios</h2>
    <form action="" method = "POST">
        <input type="text" name = "nome" placeholder = "Informe o nome: "> <br>
        <input type="text" name = "email" placeholder = "Informe seu email: "> <br>
        <input type="password" name = "senha" placeholder = "Informe sua senha: "> <br>

        <input type="submit" name = "btn" value = "Cadastrar">
    </form>
</body>
</html>



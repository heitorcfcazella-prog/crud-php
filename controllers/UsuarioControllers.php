<?php

require __DIR__ . "/../includes/db.php";
require __DIR__ . "/../models/Usuario.php";


class UsuarioController{
    private Usuario $usuario;

    public function __construct(Usuario $usuario)
    {
        $this->usuario = $usuario;
    }

    public function cadastrar(){
        $nome = trim($_POST['nome']);
        $email = filter_var($_POST['email'] , FILTER_VALIDATE_EMAIL);
        $senhaOriginal = $_POST['senha'];

        if (empty($nome)) {
            die("Nome vazio");
        }

        if (empty($_POST['email'])) {
            die("Email vazio");
        }

        if (!$email) {
            die("Email inválido");
        }

        $senhaHash = password_hash($senhaOriginal, PASSWORD_DEFAULT);

        $this->usuario->cadastrar($nome, $email, $senhaHash);

        header('Location: /../pages/login.php');
        exit();

    }
}

$usuario = new Usuario($conn);
$controller = new UsuarioController($usuario);
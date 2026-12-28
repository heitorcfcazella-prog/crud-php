<?php
session_start();

require __DIR__ . "/../includes/db.php";
require __DIR__ . "/../models/Usuario.php";
require __DIR__ . "/../exceptions/UsuarioExceptions.php";


class UsuarioController{
    private Usuario $usuario;

    public function __construct(Usuario $usuario)
    {
        $this->usuario = $usuario;
    }

    public function login(){
        $email = filter_var(trim($_POST['email']),FILTER_VALIDATE_EMAIL);
        $senha = $_POST['senha'];

        if (!$email || empty($senha)) {
            throw new AutenticacaoException("E-mail ou senha inválidos.");
        }

        $dados = $this->usuario->buscarParaLogin($email);

        if (!$dados || !password_verify($senha, $dados['senha_hash'])) {
            throw new AutenticacaoException("E-mail ou senha incorretos.");
        }

        session_regenerate_id(true);

        $_SESSION['id'] = $dados['id'];
        $_SESSION['nome'] = $dados['nome'];

        header('Location: /../index.php');

    }

    public function cadastrar(){
        $nome = trim($_POST['nome']);
        $email = filter_var($_POST['email'] , FILTER_VALIDATE_EMAIL);
        $senhaOriginal = $_POST['senha'];

        if (empty($nome)) {
            throw new DadosUsuarioInvalidosException("Nome vazio.");
        }

        if (empty($_POST['email']) or !$email) {
            throw new DadosUsuarioInvalidosException("Email vazio");
        }

        $senhaHash = password_hash($senhaOriginal, PASSWORD_DEFAULT);

        $this->usuario->cadastrar($nome, $email, $senhaHash);

        exit();

    }

    public function editar(){
        $id = $_SESSION['id'];
        $nome = trim($_POST['nome']);;
        $email = filter_var($_POST['email'] , FILTER_VALIDATE_EMAIL);

        if (empty($nome)) {
            throw new DadosUsuarioInvalidosException("Nome vazio");
        }

        if (empty($_POST['email']) or !$email) {
            throw new DadosUsuarioInvalidosException("Email inválido");
        }

        $this->usuario->editar($id, $nome, $email);

        header('Location: /../index.php');
        exit();
    }

    public function deletar(){
        if (!isset($_SESSION['id'])) {
            header('Location: /../pages/login.php');
            exit;
        }

        $id = $_SESSION['id'];
        $nomeDigitado = trim($_POST['nome']);

        $infos = $this->usuario->buscarPorId($id);
        if (!$infos) {
            session_unset();
            session_destroy();
            header('Location: /../pages/login.php');
            throw new UsuarioNaoEncontradoException("Usuário não encontrado");
        }

        if ($infos['nome'] !== $nomeDigitado) {
            header('Location: /../pages/deleta.php');
            exit;
        }

        $this->usuario->deletar($id);

        session_unset();
        session_destroy();

        header('Location: /../pages/login.php');
        exit;
    }

    public function carregarDadosUsuario() {

        if (!isset($_SESSION['id'])) {
            header('Location: /../pages/login.php');
            exit;
        }

        $id = $_SESSION['id'];

        return $this->usuario->buscarPorId($id);
    }

    public function listarUsuarios() {
        return $this->usuario->listar();
    }

    public function deslogar(){
        session_start();
        $_SESSION = [];
        session_destroy();

        header('Location: /../pages/login.php');
        exit;
    }
}

$usuario = new Usuario($conn);
$controller = new UsuarioController($usuario);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['acao'] === 'logar'){
        $controller->login();
    }
    elseif ($_POST['acao'] === 'cadastrar') {
        $controller->cadastrar();
    }
    elseif ($_POST['acao'] === 'editar') {
        $controller->editar();
    }
    elseif ($_POST['acao'] === 'deletar') {
        $controller->deletar();
    }
    elseif ($_POST['acao'] === 'deslogar') {
        $controller->deslogar();
    }
}

<?php
include('./includes/header.php');

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: /../pages/login.php');
    exit;
}

session_start();

require __DIR__ . "/../controllers/UsuarioControllers.php";

$dadosUsuario = $controller->carregarDadosUsuario();


?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar usuário</title>
</head>

<body>
    <form action="../controllers/UsuarioControllers.php" method="post">
        <input type="hidden" name="acao" value="editar">
        <h3>Altere as informações</h3>
        <label>Nome: </label>
        <input type="text" name="nome" value="<?= htmlspecialchars($dadosUsuario['nome']) ?>"><br>
        <label>E-Mail: </label>
        <input type="email" name="email" value="<?= htmlspecialchars($dadosUsuario['email']) ?>"><br>
        <input type="submit" value="Atualizar">
    </form>
</body>

</html>
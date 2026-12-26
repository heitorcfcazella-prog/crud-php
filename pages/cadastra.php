<?php
include('./includes/header.php');

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: /../pages/login.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar usuário</title>
</head>

<body>
    <form action="../controllers/UsuarioControllers.php" method="post">
        <h3>Cadastrar Usuário</h3>
        <input type="hidden" name="acao" value="cadastrar">
        <label>Nome: </label>
        <input type="text" name="nome" required><br>
        <label>E-mail: </label>
        <input type="text" name="email" required><br>
        <label>Senha: </label>
        <input type="password" name="senha" required><br>
        <input type="submit" value="Cadastrar">
    </form>
</body>

</html>
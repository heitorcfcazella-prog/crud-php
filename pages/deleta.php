<?php
include('./includes/header.php');

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: pages/login.php');
    exit;
}
$id = $_SESSION['id'];

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar usuário</title>
</head>

<body>
    <form action="../controllers/UsuarioControllers.php" method="post">
        <input type="hidden" name="acao" value="deletar">
        <h3>Digite seu nome para confirmar a ação</h3>
        <label>Nome: </label>
        <input type="text" name="nome" required><br>
        <input type="submit" value="Deletar">
    </form>
</body>

</html>
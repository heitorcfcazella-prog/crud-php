<?php
include('./includes/header.php');

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: /../pages/login.php');
    exit;
}

require __DIR__ . "/controllers/UsuarioControllers.php";

$usuarios = $controller->listarUsuarios();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Principal</title>
</head>

<body>
    <h3>Contas cadastradas</h3>
    <?php if (empty($usuarios)): ?>

        <p>Nenhum usuário cadastrado.</p>
        <hr>

    <?php else: ?>

        <?php foreach ($usuarios as $usuario): ?>

            <p><b>Nome:</b> <?= htmlspecialchars($usuario['nome']) ?></p>
            <p><b>Email: </b><?= htmlspecialchars($usuario['email']) ?></p>
            <hr>

        <?php endforeach; ?>

    <?php endif; ?>

    <form action="../controllers/UsuarioControllers.php" method="post">
        <input type="hidden" name="acao" value="deslogar">
        <input type="submit" value="Deslogar">
    </form>
</body>

</html>
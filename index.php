<?php
include('./includes/header.php');

session_start();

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

    <?php else: ?>

        <?php foreach ($usuarios as $usuario): ?>

            <p><b>Nome:</b> <?= htmlspecialchars($usuario['nome']) ?></p>
            <p><b>Email: </b><?= htmlspecialchars($usuario['email']) ?></p>
            <hr>

        <?php endforeach; ?>

    <?php endif; ?>
</body>

</html>
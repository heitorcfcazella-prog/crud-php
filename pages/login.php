<?php
include('./includes/header.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logar</title>
</head>
<body>
    <form action="../controllers/UsuarioControllers.php" method="post">
        <h3>Logar</h3>
        <input type="hidden" name="acao" value="logar">
        <label>E-mail: </label>
        <input type="text" name="email" required><br>
        <label>Senha: </label>
        <input type="password" name="senha" required><br>
        <input type="submit" value="Logar">
    </form>
</body>
</html>
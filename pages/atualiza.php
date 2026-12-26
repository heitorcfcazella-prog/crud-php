<?php
session_start();

$id = $_SESSION['usuario_id'];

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
        <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($id); ?>">
        <h3>Altere as informações</h3>
        <label>Nome: </label>
        <input type="text" name="nome"><br>
        <label>E-Mail: </label>
        <input type="email" name="email"><br>
        <input type="submit" value="Atualizar">
    </form>
</body>
</html>
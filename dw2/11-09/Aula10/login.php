<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Entrar</h1>

    <form action="validar_login.php" method="POST">
        <label>E-mail:</label>
        <input type="email" name="email" required>
        <br><br>

        <label>Senha:</label>
        <input type="password" name="senha" required>
        <br><br>

        <button type="submit">Entrar</button>
    </form>

    <p>Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
</body>
</html>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
</head>
<body>
    <h1>Criar conta</h1>

    <form action="salvar_usuario.php" method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" required>
        <br><br>

        <label>E-mail:</label>
        <input type="email" name="email" required>
        <br><br>

        <label>Data de nascimento:</label>
        <input type="date" name="nascimento" required>
        <br><br>

        <label>Senha:</label>
        <input type="password" name="senha" required>
        <br><br>

        <button type="submit">Cadastrar</button>
    </form>

    <p>Já tem uma conta? <a href="login.php">Fazer login</a></p>
</body>
</html>
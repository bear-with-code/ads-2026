<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo filme</title>
</head>
<body>
    <h1>Cadastrar filme</h1>
    <p>Sua idade: <?php echo $_SESSION["idade"]; ?> anos</p>

    <form action="salvar_filme.php" method="POST" enctype="multipart/form-data">
        <label>Nome do filme:</label>
        <input type="text" name="nome" required>
        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao" required></textarea>
        <br><br>

        <label>Foto:</label>
        <input type="file" name="foto" accept="image/*" required>
        <br><br>

        <label>Link:</label>
        <input type="url" name="link" required>
        <br><br>

        <label>Classificação indicativa (L = 0 anos):</label>
        <input type="number" name="classificacao" min="0" max="18" required>
        <br><br>

        <label>Sua nota para o filme (0 a 10):</label>
        <input type="number" name="nota_usuario" min="0" max="10" step="0.1" required>
        <br><br>

        <button type="submit">Salvar filme</button>
    </form>

    <p><a href="filmes.php">Voltar para filmes</a></p>
</body>
</html>
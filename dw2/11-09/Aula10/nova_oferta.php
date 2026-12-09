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
    <title>Nova oferta</title>
</head>
<body>
    <h1>Cadastrar oferta</h1>

    <form action="salvar_oferta.php" method="POST" enctype="multipart/form-data">
        <label>Nome da oferta:</label>
        <input type="text" name="nome" required>
        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao" required></textarea>
        <br><br>

        <label>Foto:</label>
        <input type="file" name="foto" accept="image/*" required>
        <br><br>

        <label>Link da oferta:</label>
        <input type="url" name="link" required>
        <br><br>

        <label>Valor:</label>
        <input type="number" name="valor" step="0.01" min="0" required>
        <br><br>

        <button type="submit">Salvar oferta</button>
    </form>

    <p><a href="ofertas.php">Voltar para ofertas</a></p>
</body>
</html>
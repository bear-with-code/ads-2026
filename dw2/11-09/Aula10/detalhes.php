<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"];

$sql = "SELECT ofertas.*, usuarios.nome AS nome_usuario
        FROM ofertas
        INNER JOIN usuarios ON ofertas.id_usuario = usuarios.id
        WHERE ofertas.id = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id]);
$oferta = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$oferta) {
    die("Oferta não encontrada. <a href='ofertas.php'>Voltar</a>");
}

$sql = "SELECT comentarios.*, usuarios.nome AS nome_usuario
        FROM comentarios
        INNER JOIN usuarios ON comentarios.id_usuario = usuarios.id
        WHERE comentarios.id_oferta = ?
        ORDER BY comentarios.id DESC";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id]);
$comentarios = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Detalhes da oferta</title>
</head>
<body>
    <h1><?php echo $oferta["nome"]; ?></h1>

    <img src="<?php echo $oferta["foto"]; ?>" alt="Foto da oferta" width="300">
    <p><strong>Descrição:</strong> <?php echo $oferta["descricao"]; ?></p>
    <p><strong>Valor:</strong> R$ <?php echo number_format($oferta["valor"], 2, ",", "."); ?></p>
    <p><strong>Link:</strong> <a href="<?php echo $oferta["link"]; ?>" target="_blank">Acessar oferta</a></p>
    <p><strong>Publicado por:</strong> <?php echo $oferta["nome_usuario"]; ?></p>

    <?php if ($oferta["id_usuario"] == $_SESSION["id_usuario"]) { ?>
        <form action="apagar_oferta.php" method="POST" onsubmit="return confirm('Apagar esta oferta e seus comentários?')">
            <input type="hidden" name="id_oferta" value="<?php echo $oferta["id"]; ?>">
            <button type="submit">Apagar oferta</button>
        </form>
    <?php } ?>

    <hr>
    <h2>Comentar oferta</h2>
    <form action="comentar.php" method="POST">
        <input type="hidden" name="id_oferta" value="<?php echo $oferta["id"]; ?>">
        <label>Comentário:</label>
        <br>
        <textarea name="comentario" required></textarea>
        <br>
        <button type="submit">Enviar comentário</button>
    </form>

    <h2>Comentários</h2>
    <?php foreach ($comentarios as $comentario) { ?>
        <div>
            <p><strong><?php echo $comentario["nome_usuario"]; ?>:</strong></p>
            <p><?php echo $comentario["comentario"]; ?></p>

            <?php if ($comentario["id_usuario"] == $_SESSION["id_usuario"]) { ?>
                <form action="apagar_comentario.php" method="POST">
                    <input type="hidden" name="id_comentario" value="<?php echo $comentario["id"]; ?>">
                    <input type="hidden" name="id_oferta" value="<?php echo $oferta["id"]; ?>">
                    <button type="submit">Apagar comentário</button>
                </form>
            <?php } ?>
        </div>
        <hr>
    <?php } ?>

    <p><a href="ofertas.php">Voltar para ofertas</a></p>
</body>
</html>
<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];
$id_filme = $_GET["id"];

$sql = "SELECT filmes.*, usuarios.nome AS nome_usuario
        FROM filmes
        INNER JOIN usuarios ON filmes.id_usuario = usuarios.id
        WHERE filmes.id = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_filme]);
$filme = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$filme) {
    die("Filme não encontrado. <a href='filmes.php'>Voltar</a>");
}

$sql = "SELECT id FROM amigos WHERE id_usuario = ? AND id_amigo = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario, $filme["id_usuario"]]);
$eh_amigo = $consulta->fetch();

$sql = "SELECT COUNT(*) AS total FROM curtidas WHERE id_filme = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_filme]);
$total_curtidas = $consulta->fetch(PDO::FETCH_ASSOC);

if ($eh_amigo) {
    $sql = "SELECT comentarios.*, usuarios.nome AS nome_usuario
            FROM comentarios
            INNER JOIN usuarios ON comentarios.id_usuario = usuarios.id
            WHERE comentarios.id_filme = ?
            ORDER BY comentarios.id DESC";
    $consulta = $conexao->prepare($sql);
    $consulta->execute([$id_filme]);
    $comentarios = $consulta->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Detalhes do filme</title>
</head>
<body>
    <h1><?php echo $filme["nome"]; ?></h1>

    <img src="<?php echo $filme["foto"]; ?>" alt="Foto do filme" width="300">
    <p><strong>Descrição:</strong> <?php echo $filme["descricao"]; ?></p>
    <p><strong>Classificação:</strong> <?php echo $filme["classificacao"]; ?> anos</p>
    <p><strong>Nota de quem cadastrou:</strong> <?php echo $filme["nota_usuario"]; ?></p>
    <p><strong>Link:</strong> <a href="<?php echo $filme["link"]; ?>" target="_blank">Acessar</a></p>
    <p><strong>Cadastrado por:</strong> <?php echo $filme["nome_usuario"]; ?></p>

    <p>Total de curtidas: <?php echo $total_curtidas["total"]; ?></p>

    <form action="curtir.php" method="POST">
        <input type="hidden" name="id_filme" value="<?php echo $filme["id"]; ?>">
        <button type="submit">Curtir</button>
    </form>

    <?php if ($eh_amigo) { ?>
        <h2>Comentar filme</h2>
        <form action="comentar.php" method="POST">
            <input type="hidden" name="id_filme" value="<?php echo $filme["id"]; ?>">
            <textarea name="comentario" required></textarea>
            <br>
            <button type="submit">Enviar comentário</button>
        </form>

        <h2>Comentários</h2>
        <?php foreach ($comentarios as $comentario) { ?>
            <p><strong><?php echo $comentario["nome_usuario"]; ?>:</strong>
            <?php echo $comentario["comentario"]; ?></p>
            <hr>
        <?php } ?>
    <?php } else { ?>
        <p>Somente amigos de quem cadastrou o filme podem comentar e ver os comentários.</p>
    <?php } ?>

    <p><a href="filmes.php">Voltar para filmes</a></p>
</body>
</html>
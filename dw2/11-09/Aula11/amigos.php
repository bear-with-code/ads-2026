<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];

$sql = "SELECT pendente.id, usuarios.nome, usuarios.id AS id_usuario
        FROM pendente
        INNER JOIN usuarios ON pendente.id_usuario = usuarios.id
        WHERE pendente.id_amigo = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario]);
$solicitacoes = $consulta->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT usuarios.id, usuarios.nome
        FROM amigos
        INNER JOIN usuarios ON amigos.id_amigo = usuarios.id
        WHERE amigos.id_usuario = ?
        ORDER BY usuarios.nome";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario]);
$amigos = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meus amigos</title>
</head>
<body>
    <h1>Solicitações recebidas</h1>

    <?php foreach ($solicitacoes as $solicitacao) { ?>
        <div>
            <p><?php echo $solicitacao["nome"]; ?> quer ser seu amigo.</p>
            <form action="aprovar_amizade.php" method="POST">
                <input type="hidden" name="id_pendente" value="<?php echo $solicitacao["id"]; ?>">
                <button type="submit">Aprovar amizade</button>
            </form>
        </div>
        <hr>
    <?php } ?>

    <h2>Meus amigos</h2>
    <?php foreach ($amigos as $amigo) { ?>
        <p><?php echo $amigo["nome"]; ?></p>
    <?php } ?>

    <p><a href="usuarios.php">Encontrar usuários</a></p>
    <p><a href="filmes.php">Voltar para filmes</a></p>
</body>
</html>
<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT filmes.*, usuarios.nome AS nome_usuario
        FROM filmes
        INNER JOIN usuarios ON filmes.id_usuario = usuarios.id
        ORDER BY filmes.id DESC";
$consulta = $conexao->prepare($sql);
$consulta->execute();
$filmes = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Filmes</title>
</head>
<body>
    <h1>Sugestão de filmes</h1>
    <p>Olá, <?php echo $_SESSION["nome"]; ?>! Idade: <?php echo $_SESSION["idade"]; ?></p>

    <p>
        <a href="novo_filme.php">Cadastrar filme</a> |
        <a href="usuarios.php">Encontrar amigos</a> |
        <a href="amigos.php">Meus amigos</a> |
        <a href="sair.php">Sair</a>
    </p>

    <?php foreach ($filmes as $filme) { ?>
        <div>
            <a href="detalhes.php?id=<?php echo $filme["id"]; ?>">
                <img src="<?php echo $filme["foto"]; ?>" alt="Foto do filme" width="180">
            </a>
            <h3><?php echo $filme["nome"]; ?></h3>
            <p>Classificação: <?php echo $filme["classificacao"]; ?> anos</p>
            <p>Nota de quem cadastrou: <?php echo $filme["nota_usuario"]; ?></p>
            <p>Cadastrado por: <?php echo $filme["nome_usuario"]; ?></p>
            <a href="detalhes.php?id=<?php echo $filme["id"]; ?>">Ver filme</a>
        </div>
        <hr>
    <?php } ?>
</body>
</html>
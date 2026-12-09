<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM ofertas ORDER BY id DESC";
$consulta = $conexao->prepare($sql);
$consulta->execute();
$ofertas = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ofertas</title>
</head>
<body>
    <h1>Ofertas</h1>
    <p>Olá, <?php echo $_SESSION["nome_usuario"]; ?>!</p>

    <p>
        <a href="nova_oferta.php">Cadastrar oferta</a> |
        <a href="sair.php">Sair</a>
    </p>

    <?php foreach ($ofertas as $oferta) { ?>
        <div>
            <a href="detalhes.php?id=<?php echo $oferta["id"]; ?>">
                <img src="<?php echo $oferta["foto"]; ?>" alt="Foto da oferta" width="200">
            </a>
            <h3><?php echo $oferta["nome"]; ?></h3>
            <p>R$ <?php echo number_format($oferta["valor"], 2, ",", "."); ?></p>
            <a href="detalhes.php?id=<?php echo $oferta["id"]; ?>">Ver oferta</a>
        </div>
        <hr>
    <?php } ?>
</body>
</html>
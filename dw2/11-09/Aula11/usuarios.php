<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];

$sql = "SELECT * FROM usuarios WHERE id != ? ORDER BY nome";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario]);
$usuarios = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Encontrar amigos</title>
</head>
<body>
    <h1>Encontrar usuários</h1>

    <?php foreach ($usuarios as $usuario) { ?>
        <div>
            <p><?php echo $usuario["nome"]; ?></p>

            <form action="solicitar_amizade.php" method="POST">
                <input type="hidden" name="id_amigo" value="<?php echo $usuario["id"]; ?>">
                <button type="submit">Solicitar amizade</button>
            </form>
        </div>
        <hr>
    <?php } ?>

    <p><a href="filmes.php">Voltar para filmes</a></p>
</body>
</html>
<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];
$id_pendente = $_POST["id_pendente"];

$sql = "SELECT * FROM pendente WHERE id = ? AND id_amigo = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_pendente, $id_usuario]);
$solicitacao = $consulta->fetch(PDO::FETCH_ASSOC);

if ($solicitacao) {
    $id_amigo = $solicitacao["id_usuario"];

    $sql = "INSERT INTO amigos (id_usuario, id_amigo) VALUES (?, ?)";
    $consulta = $conexao->prepare($sql);
    $consulta->execute([$id_usuario, $id_amigo]);

    $sql = "INSERT INTO amigos (id_usuario, id_amigo) VALUES (?, ?)";
    $consulta = $conexao->prepare($sql);
    $consulta->execute([$id_amigo, $id_usuario]);

    $sql = "DELETE FROM pendente WHERE id = ?";
    $consulta = $conexao->prepare($sql);
    $consulta->execute([$id_pendente]);
}

header("Location: amigos.php");
exit;
?>
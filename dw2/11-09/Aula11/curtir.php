<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];
$id_filme = $_POST["id_filme"];

$sql = "SELECT id FROM curtidas WHERE id_usuario = ? AND id_filme = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario, $id_filme]);

if (!$consulta->fetch()) {
    $sql = "INSERT INTO curtidas (id_usuario, id_filme) VALUES (?, ?)";
    $consulta = $conexao->prepare($sql);
    $consulta->execute([$id_usuario, $id_filme]);
}

header("Location: detalhes.php?id=" . $id_filme);
exit;
?>
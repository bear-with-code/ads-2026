<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];
$id_filme = $_POST["id_filme"];
$comentario = $_POST["comentario"];

$sql = "SELECT id_usuario FROM filmes WHERE id = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_filme]);
$filme = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$filme) {
    die("Filme não encontrado.");
}

$sql = "SELECT id FROM amigos WHERE id_usuario = ? AND id_amigo = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario, $filme["id_usuario"]]);

if (!$consulta->fetch()) {
    die("Você só pode comentar em filmes cadastrados por seus amigos. <a href='filmes.php'>Voltar</a>");
}

$sql = "INSERT INTO comentarios (id_usuario, id_filme, comentario)
        VALUES (?, ?, ?)";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario, $id_filme, $comentario]);

header("Location: detalhes.php?id=" . $id_filme);
exit;
?>
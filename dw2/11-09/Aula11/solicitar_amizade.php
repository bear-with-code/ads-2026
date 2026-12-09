<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];
$id_amigo = $_POST["id_amigo"];

if ($id_usuario == $id_amigo) {
    die("Você não pode solicitar amizade para si mesmo. <a href='usuarios.php'>Voltar</a>");
}

$sql = "SELECT id FROM amigos
        WHERE (id_usuario = ? AND id_amigo = ?)
        OR (id_usuario = ? AND id_amigo = ?)";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario, $id_amigo, $id_amigo, $id_usuario]);

if ($consulta->fetch()) {
    die("Vocês já são amigos. <a href='usuarios.php'>Voltar</a>");
}

$sql = "SELECT id FROM pendente
        WHERE (id_usuario = ? AND id_amigo = ?)
        OR (id_usuario = ? AND id_amigo = ?)";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario, $id_amigo, $id_amigo, $id_usuario]);

if ($consulta->fetch()) {
    die("Já existe uma solicitação de amizade. <a href='usuarios.php'>Voltar</a>");
}

$sql = "INSERT INTO pendente (id_usuario, id_amigo) VALUES (?, ?)";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario, $id_amigo]);

header("Location: amigos.php");
exit;
?>
<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_comentario = $_POST["id_comentario"];
$id_oferta = $_POST["id_oferta"];
$id_usuario = $_SESSION["id_usuario"];

$sql = "DELETE FROM comentarios WHERE id = ? AND id_usuario = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_comentario, $id_usuario]);

header("Location: detalhes.php?id=" . $id_oferta);
exit;
?>
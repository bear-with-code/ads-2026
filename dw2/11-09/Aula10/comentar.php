<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];
$id_oferta = $_POST["id_oferta"];
$comentario = $_POST["comentario"];

$sql = "INSERT INTO comentarios (id_usuario, id_oferta, comentario)
        VALUES (?, ?, ?)";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_usuario, $id_oferta, $comentario]);

header("Location: detalhes.php?id=" . $id_oferta);
exit;
?>
<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_oferta = $_POST["id_oferta"];
$id_usuario = $_SESSION["id_usuario"];

$sql = "DELETE FROM comentarios WHERE id_oferta = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_oferta]);

$sql = "DELETE FROM ofertas WHERE id = ? AND id_usuario = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$id_oferta, $id_usuario]);

header("Location: ofertas.php");
exit;
?>
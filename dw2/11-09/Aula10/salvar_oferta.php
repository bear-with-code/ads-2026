<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];
$nome = $_POST["nome"];
$descricao = $_POST["descricao"];
$link = $_POST["link"];
$valor = $_POST["valor"];

$nome_foto = time() . "_" . $_FILES["foto"]["name"];
$caminho = "fotos/" . $nome_foto;

if (move_uploaded_file($_FILES["foto"]["tmp_name"], $caminho)) {
    $sql = "INSERT INTO ofertas (id_usuario, nome, descricao, foto, link, valor)
            VALUES (?, ?, ?, ?, ?, ?)";

    $consulta = $conexao->prepare($sql);
    $consulta->execute([$id_usuario, $nome, $descricao, $caminho, $link, $valor]);

    header("Location: ofertas.php");
    exit;
} else {
    echo "Não foi possível enviar a foto.";
}
?>
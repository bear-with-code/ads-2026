<?php
session_start();
include "conexao.php";

$email = $_POST["email"];
$senha = $_POST["senha"];

$sql = "SELECT * FROM usuarios WHERE email = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$email]);

$usuario = $consulta->fetch(PDO::FETCH_ASSOC);

if ($usuario && password_verify($senha, $usuario["senha"])) {
    $_SESSION["id_usuario"] = $usuario["id"];
    $_SESSION["nome_usuario"] = $usuario["nome"];

    header("Location: ofertas.php");
    exit;
} else {
    echo "E-mail ou senha incorretos. <a href='login.php'>Tentar novamente</a>";
}
?>
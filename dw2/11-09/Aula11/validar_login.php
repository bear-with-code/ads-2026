<?php
session_start();
include "conexao.php";

$email = $_POST["email"];
$senha = hash("sha256", $_POST["senha"]);

$sql = "SELECT * FROM usuarios WHERE email = ? AND senha = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$email, $senha]);

$usuario = $consulta->fetch(PDO::FETCH_ASSOC);

if ($usuario) {
    $nascimento = new DateTime($usuario["nascimento"]);
    $hoje = new DateTime();
    $idade = $hoje->diff($nascimento)->y;

    $_SESSION["id_usuario"] = $usuario["id"];
    $_SESSION["nome"] = $usuario["nome"];
    $_SESSION["idade"] = $idade;

    header("Location: filmes.php");
    exit;
} else {
    echo "E-mail ou senha incorretos. <a href='login.php'>Tentar novamente</a>";
}
?>
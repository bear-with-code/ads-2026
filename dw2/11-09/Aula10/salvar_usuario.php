<?php
include "conexao.php";

$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
$consulta = $conexao->prepare($sql);
$consulta->execute([$nome, $email, $senha]);

header("Location: login.php");
exit;
?>
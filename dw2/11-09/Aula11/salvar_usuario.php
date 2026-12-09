<?php
include "conexao.php";

$nome = $_POST["nome"];
$email = $_POST["email"];
$nascimento = $_POST["nascimento"];
$senha = hash("sha256", $_POST["senha"]);

$sql = "INSERT INTO usuarios (nome, email, nascimento, senha)
        VALUES (?, ?, ?, ?)";
$consulta = $conexao->prepare($sql);
$consulta->execute([$nome, $email, $nascimento, $senha]);

header("Location: login.php");
exit;
?>
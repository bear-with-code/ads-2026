<?php
session_start();
include "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];
$idade = $_SESSION["idade"];
$nome = $_POST["nome"];
$descricao = $_POST["descricao"];
$link = $_POST["link"];
$classificacao = $_POST["classificacao"];
$nota_usuario = $_POST["nota_usuario"];

if ($classificacao > $idade) {
    echo "Você não pode cadastrar um filme com classificação maior que sua idade.";
    echo "<br><a href='novo_filme.php'>Voltar</a>";
    exit;
}

$nome_foto = time() . "_" . basename($_FILES["foto"]["name"]);
$caminho = "fotos/" . $nome_foto;

if (move_uploaded_file($_FILES["foto"]["tmp_name"], $caminho)) {
    $sql = "INSERT INTO filmes
            (id_usuario, nome, descricao, foto, link, classificacao, nota_usuario)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $consulta = $conexao->prepare($sql);
    $consulta->execute([
        $id_usuario,
        $nome,
        $descricao,
        $caminho,
        $link,
        $classificacao,
        $nota_usuario
    ]);

    header("Location: filmes.php");
    exit;
} else {
    echo "Não foi possível enviar a foto. Confira se a pasta fotos existe.";
}
?>
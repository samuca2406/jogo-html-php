<?php
include_once("conexao.php");

if (!isset($_POST['nome']) || !isset($_POST['senha'])) {
    echo "Preencha todos os campos!";
    exit;
}

$nome = mysqli_real_escape_string($conexao, $_POST['nome']);
$senha = mysqli_real_escape_string($conexao, $_POST['senha']);

$sql = "INSERT INTO usuarios (nome, senha, tentativas) VALUES ('$nome', '$senha', 0)";

if (mysqli_query($conexao, $sql)) {
    // redireciona para a página de login
    header("Location: loguin.html");
    exit;
} else {
    echo "Erro ao cadastrar! Talvez o nome já exista.";
}

mysqli_close($conexao);
?>

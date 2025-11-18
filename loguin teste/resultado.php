<?php
session_start();
include_once("conexao.php");

if (!isset($_SESSION['id'])) {
    echo "Você não está logado.";
    exit;
}

$pontos = isset($_SESSION['pontos']) ? $_SESSION['pontos'] : 0;
$id = $_SESSION['id'];

mysqli_query($conexao, "INSERT INTO pontuacao (usuario_id, pontos) VALUES ($id, $pontos)");

echo "<h2>Seu resultado: $pontos pontos</h2>";

if ($pontos >= 17) {
    echo "Parabéns, mandou muito bem!";
} else if ($pontos >= 10) {
    echo "Bom, continue estudando!";
} else {
    echo "Você precisa estudar mais!";
}

// opcional: destruir sessão do quiz, manter sessão de usuário
unset($_SESSION['quiz']);
unset($_SESSION['pos']);
unset($_SESSION['pontos']);
?>

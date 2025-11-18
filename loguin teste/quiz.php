<?php
session_start();
include_once("conexao.php");

$sql = "SELECT * FROM perguntas LIMIT 20";
$result = mysqli_query($conexao, $sql);

$perguntas = [];
while ($p = mysqli_fetch_assoc($result)) {
    $perguntas[] = $p;
}

if (count($perguntas) == 0) {
    echo "Não há perguntas no banco. Insira 20 perguntas na tabela 'perguntas'.";
    exit;
}

$_SESSION['quiz'] = $perguntas;
$_SESSION['pos'] = 0;
$_SESSION['pontos'] = 0;

header("Location: pergunta.php");
exit;
?>

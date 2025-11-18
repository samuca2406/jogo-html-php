<?php
session_start();

if (!isset($_SESSION['quiz'])) {
    echo "Quiz não iniciado.";
    exit;
}

if (!isset($_POST['resp'])) {
    echo "Selecione uma resposta.";
    exit;
}

$resp = $_POST['resp'];
$pos = $_SESSION['pos'];
$perg = $_SESSION['quiz'][$pos];

if ($resp == $perg['correta']) {
    $_SESSION['pontos'] = $_SESSION['pontos'] + 1;
}

$_SESSION['pos']++;

if ($_SESSION['pos'] >= count($_SESSION['quiz'])) {
    header("Location: resultado.php");
    exit;
} else {
    header("Location: pergunta.php");
    exit;
}
?>

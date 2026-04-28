<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

include "conexao.php";

$id = (int)$_GET['id'];

$stmt = $conexao->prepare("DELETE FROM tarefas WHERE id=?");
$stmt->execute([$id]);

header('Location: index.php');
exit;
?>
<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

include "conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = $_POST['titulo'];
    $descricao = $_POST['descricao'];

    $stmt = $conexao->prepare("INSERT INTO tarefas (titulo, descricao, status) VALUES (?, ?, 'pendente')");
    $stmt->execute([$titulo, $descricao]);

    header('Location: index.php');
    exit;
}

$pageTitle = 'Nova Tarefa';
include "header.php";
?>

<div class="container mt-4">
    <h4>Nova Tarefa</h4>
    <div class="card p-4 mt-3">
        <form method="POST">
            <div class="mb-3">
                <label>Título: *</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Descrição:</label>
                <textarea name="descricao" class="form-control" rows="4"></textarea>
            </div>
            <button class="btn btn-success" type="submit">Salvar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php include "footer.php"; ?>
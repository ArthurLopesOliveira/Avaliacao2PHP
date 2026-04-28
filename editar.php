<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

include "conexao.php";

$id = (int)$_GET['id'];

$stmt = $conexao->prepare("SELECT * FROM tarefas WHERE id = ?");
$stmt->execute([$id]);
$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarefa) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $status    = $_POST['status'];

    $stmt = $conexao->prepare("UPDATE tarefas SET titulo=?, descricao=?, status=? WHERE id=?");
    $stmt->execute([$titulo, $descricao, $status, $id]);

    header('Location: index.php');
    exit;
}

$pageTitle = 'Editar Tarefa';
include "header.php";
?>

<div class="container mt-4">
    <h4>Editar Tarefa</h4>
    <div class="card p-4 mt-3">
        <form method="POST">
            <div class="mb-3">
                <label>Título: *</label>
                <input type="text" name="titulo" class="form-control"
                       value="<?= htmlspecialchars($tarefa['titulo']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Descrição:</label>
                <textarea name="descricao" class="form-control" rows="4"><?= htmlspecialchars($tarefa['descricao']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Status:</label>
                <select name="status" class="form-control">
                    <option value="pendente"  <?= $tarefa['status'] === 'pendente'  ? 'selected' : '' ?>>Pendente</option>
                    <option value="concluida" <?= $tarefa['status'] === 'concluida' ? 'selected' : '' ?>>Concluída</option>
                </select>
            </div>
            <button class="btn btn-primary" type="submit">Salvar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php include "footer.php"; ?>
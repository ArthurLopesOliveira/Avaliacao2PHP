<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

include "conexao.php";

// Tabela tarefas não tem usuario_id, lista todas
$stmt = $conexao->prepare("SELECT * FROM tarefas");
$stmt->execute();
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Minhas Tarefas';
include "header.php";
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Minhas Tarefas</h4>
        <a href="nova.php" class="btn btn-success">+ Nova Tarefa</a>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Título</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($tarefas)): ?>
            <tr>
                <td colspan="3" class="text-center">Nenhuma tarefa cadastrada.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($tarefas as $t): ?>
            <tr>
                <td><?= htmlspecialchars($t['titulo']) ?></td>
                <td>
                    <?php if ($t['status'] === 'concluida'): ?>
                        <span class="badge bg-success">Concluída</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Pendente</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="editar.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                    <?php if ($t['status'] !== 'concluida'): ?>
                        <a href="concluir.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-success"
                           onclick="return confirm('Marcar como concluída?')">Concluir</a>
                    <?php endif; ?>
                    <a href="excluir.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Excluir esta tarefa?')">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "footer.php"; ?>
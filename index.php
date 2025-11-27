<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}

require "../config/conexao.php";

$id = $_SESSION["usuario_id"];

$totalPendentes = $pdo->query("SELECT COUNT(*) FROM tarefas WHERE usuario_id = $id AND concluida = 0")->fetchColumn();
$totalConcluidas = $pdo->query("SELECT COUNT(*) FROM tarefas WHERE usuario_id = $id AND concluida = 1")->fetchColumn();
$pendentes = $pdo->query("SELECT * FROM tarefas WHERE usuario_id = $id AND concluida = 0 ORDER BY id DESC")->fetchAll();
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<h2>Dashboard</h2>

<canvas id="grafico"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grafico');

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Pendentes', 'Concluídas'],
        datasets: [{
            data: [<?= $totalPendentes ?>, <?= $totalConcluidas ?>],
        }]
    }
});
</script>


<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <h2 class="title">Página Inicial</h2>

    <h3 class="subtitle">Tarefas Pendentes</h3>

    <ul class="task-list">
        <?php foreach ($pendentes as $t): ?>
            <li class="task-item">

                <span class="task-title">
                    <?= htmlspecialchars($t['titulo']) ?>
                </span>

                <div class="task-actions">
                    <a class="btn btn-done" href="../tarefas/concluir.php?id=<?= $t['id'] ?>">✔ Concluir</a>
                    <a class="btn btn-edit" href="../tarefas/editar.php?id=<?= $t['id'] ?>">✏ Editar</a>
                    <a class="btn btn-delete" href="../tarefas/deletar.php?id=<?= $t['id'] ?>" onclick="return confirm('Excluir?')">🗑 Apagar</a>
                </div>

            </li>
        <?php endforeach; ?>
    </ul>

</div>

<?php include "../includes/footer.php"; ?>

</body>

</html>
<?php
session_start();
require "../config/conexao.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/index.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Filtro de busca e status
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : "";
$status = isset($_GET['status']) ? $_GET['status'] : "todas";

$sql = "SELECT * FROM tarefas WHERE usuario_id = ?";

// Filtros dinâmicos
if ($busca != "") {
    $sql .= " AND (titulo LIKE ? OR descricao LIKE ?)";
}

if ($status == "pendentes") {
    $sql .= " AND concluida = 0";
} elseif ($status == "concluidas") {
    $sql .= " AND concluida = 1";
}

$sql .= " ORDER BY data_criacao DESC";

$stmt = $conn->prepare($sql);

// Bind dinâmico
if ($busca != "") {
    $like = "%$busca%";
    $stmt->bind_param("iss", $usuario_id, $like, $like);
} else {
    $stmt->bind_param("i", $usuario_id);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Minhas Tarefas</title>
</head>
<body>

<h2>Lista de Tarefas</h2>

<form method="GET">
    Buscar: <input type="text" name="busca" value="<?= $busca ?>">
    <select name="status">
        <option value="todas" <?= $status == "todas" ? "selected" : "" ?>>Todas</option>
        <option value="pendentes" <?= $status == "pendentes" ? "selected" : "" ?>>Pendentes</option>
        <option value="concluidas" <?= $status == "concluidas" ? "selected" : "" ?>>Concluídas</option>
    </select>
    <button type="submit">Filtrar</button>
</form>

<br>

<a href="nova_tarefa.php">+ Nova Tarefa</a>
<a href="logout.php" style="margin-left:20px;">Sair</a>

<hr>

<?php if ($result->num_rows > 0): ?>
    <ul>
        <?php while ($tarefa = $result->fetch_assoc()): ?>
            <li>
                <strong><?= htmlspecialchars($tarefa['titulo']) ?></strong><br>
                <?= nl2br(htmlspecialchars($tarefa['descricao'])) ?><br>
                Status: <?= $tarefa['concluida'] ? "✔ Concluída" : "⏳ Pendente" ?><br>

                <a href="editar_tarefa.php?id=<?= $tarefa['id'] ?>">Editar</a> |
                <a href="remover_tarefa.php?id=<?= $tarefa['id'] ?>" onclick="return confirm('Tem certeza?')">Remover</a> |
                <?php if (!$tarefa['concluida']): ?>
                    <a href="concluir_tarefa.php?id=<?= $tarefa['id'] ?>">Marcar concluída</a>
                <?php endif; ?>

                <hr>
            </li>
        <?php endwhile; ?>
    </ul>
<?php else: ?>
    <p>Nenhuma tarefa encontrada.</p>
<?php endif; ?>

</body>
</html>

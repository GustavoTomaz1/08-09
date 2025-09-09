<?php
session_start();

if (!isset($_SESSION['tarefas'])) {
    $_SESSION['tarefas'] = [];
}

if (isset($_GET['apagar'])) {
    $indice = $_GET['apagar'];
    if (isset($_SESSION['tarefas'][$indice])) {
        unset($_SESSION['tarefas'][$indice]);
        $_SESSION['tarefas'] = array_values($_SESSION['tarefas']);
    }
    header('Location: todas.php');
    exit();
}
?>

<?php include 'menu.php'; ?>
<title>Todas as Tarefas</title>

<div class="container mt-4">
    <h1>Todas as Tarefas</h1>
    
    <?php if (empty($_SESSION['tarefas'])): ?>
        <p>Nenhuma tarefa cadastrada.</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($_SESSION['tarefas'] as $indice => $tarefa): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>
                        <?php echo htmlspecialchars($tarefa['nome']); ?> - 
                        <small class="text-muted"><?php echo date('d/m/Y', strtotime($tarefa['data'])); ?></small>
                    </span>
                    <a href="todas.php?apagar=<?php echo $indice; ?>" class="btn btn-danger btn-sm">Apagar</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

</body>
</html>
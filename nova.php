<?php
session_start();

if (!isset($_SESSION['tarefas'])) {
    $_SESSION['tarefas'] = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['nome_tarefa'])) {
    $_SESSION['tarefas'][] = [
        'nome' => $_POST['nome_tarefa'],
        'data' => $_POST['data_tarefa']
    ];
    header('Location: todas.php');
    exit();
}
?>

<?php include 'menu.php'; ?>
<title>Nova Tarefa</title>

<div class="container mt-4">
    <h1>Nova Tarefa</h1>
    <form action="nova.php" method="POST">
        <div class="mb-3">
            <label for="nome_tarefa" class="form-label">Nome da Tarefa</label>
            <input type="text" class="form-control" id="nome_tarefa" name="nome_tarefa" required>
        </div>
        <div class="mb-3">
            <label for="data_tarefa" class="form-label">Data</label>
            <input type="date" class="form-control" id="data_tarefa" name="data_tarefa" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Cadastrar</button>
    </form>
</div>

</body>
</html>
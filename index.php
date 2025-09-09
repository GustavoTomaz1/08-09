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
    header('Location: index.php');
    exit();
}
?>

<?php include 'menu.php'; ?>
<title>Tarefas de Hoje</title>

<div class="container mt-4">
    <h1>Tarefas de Hoje (<?php echo date('d/m/Y'); ?>)</h1>
    
    <ul class="list-group">
        <?php
        $data_hoje = date('Y-m-d');
        $tarefas_hoje = false;
        
        foreach ($_SESSION['tarefas'] as $indice => $tarefa) {
            if ($tarefa['data'] == $data_hoje) {
                $tarefas_hoje = true;
                echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
                echo '<span>' . htmlspecialchars($tarefa['nome']) . '</span>';
                echo '<a href="index.php?apagar=' . $indice . '" class="btn btn-danger btn-sm">Apagar</a>';
                echo '</li>';
            }
        }

        if (!$tarefas_hoje) {
            echo '<p>Nenhuma tarefa para hoje.</p>';
        }
        ?>
    </ul>
</div>

</body>
</html>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Tarefas</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Hoje</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="nova.php">Nova</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="todas.php">Todas</a>
                    </li>
                </ul>
                <span class="navbar-text">
                    Total: <?php echo count($_SESSION['tarefas']); ?>
                </span>
            </div>
        </div>
    </nav>
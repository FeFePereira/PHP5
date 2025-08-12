<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primeira</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Minha App</a>
            <div class="d-flex">
                <?php
                if (!isset($_SESSION['nome'])) {
                    echo '<a class="nav-link text-white" href="primeira.php">Primeira página</a>';
                } else {
                    echo '<span class="navbar-text text-white">Bem-vindo, ' . $_SESSION['nome'] . '</span>';
                }
                ?>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Página Principal</h1>
        <p>Seja bem-vindo!</p>
        <hr>
        <form action="salva.php" method="get">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome:</label>
                <input type="text" class="form-control" id="nome" name="nome">
            </div>
            <button type="submit" class="btn btn-primary">Verificar</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
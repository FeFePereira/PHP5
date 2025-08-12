<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostra</title>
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
        <h1>Página de Exibição</h1>
        <?php
        if (isset($_SESSION['nome'])) {
            $nome = $_SESSION['nome'];
            echo "<h2>Bem-vindo, $nome!</h2>"; 
            echo '<p>Seu nome foi salvo com sucesso.</p>';
        } else {
            echo '<h2>Erro!</h2>';
            echo '<p>Nenhum nome foi salvo na sessão.</p>';
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$paginaAtual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Alunos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Sistema Alunos</a>
            <div class="navbar-nav">
                <a class="nav-link <?php echo ($paginaAtual == 'formulario.php') ? 'active' : ''; ?>" href="formulario.php">Cadastrar</a>
                <a class="nav-link <?php echo ($paginaAtual == 'mostra2.php') ? 'active' : ''; ?>" href="mostra2.php">Mostrar</a>
                <a class="nav-link <?php echo ($paginaAtual == 'mostra_idade.php') ? 'active' : ''; ?>" href="mostra_idade.php">Idade</a>
                <a class="nav-link" href="sair.php">Sair</a>
            </div>
        </div>
    </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
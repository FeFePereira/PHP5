<?php
include 'aluno.php'; 
session_start();

if (!isset($_SESSION['aluno']) || !($_SESSION['aluno'] instanceof Aluno)) {
    header('Location: formulario.php');
    exit();
}
$aluno = $_SESSION['aluno'];
?>

<?php include 'menu.php'; ?>
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            Dados do Aluno
        </div>
        <div class="card-body">
            <p class="card-text">Nome: <?php echo $aluno->nome; ?></p>
            <p class="card-text">Nascimento: <?php echo $aluno->nascimento; ?></p>
            <p class="card-text">Curso: <?php echo $aluno->curso; ?></p>
            <p class="card-text">Matrícula: <?php echo $aluno->matricula; ?></p>
        </div>
    </div>
</div>
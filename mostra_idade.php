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
    <div class="alert alert-info">
        <?php echo htmlspecialchars($aluno->nome) . ', ' . $aluno->idade() . ' anos'; ?>
    </div>
</div>
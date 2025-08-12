<?php
include 'aluno.php'; 
session_start();

$aluno = new Aluno();
$aluno->nome = $_POST['nome'];
$aluno->nascimento = $_POST['nascimento'];
$aluno->curso = $_POST['curso'];
$aluno->matricula = $_POST['matricula'];

$_SESSION['aluno'] = $aluno;
?>

<?php include 'menu.php'; ?>
<div class="container mt-5">
    <h2>Dados Recebidos</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#alunoModal">
        Mostrar
    </button>

    <div class="modal fade" id="alunoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Aluno Cadastrado</h5>
                </div>
                <div class="modal-body">
                    <p>Nome: <?php echo $aluno->nome; ?></p>
                    <p>Nascimento: <?php echo $aluno->nascimento; ?></p>
                    <p>Curso: <?php echo $aluno->curso; ?></p>
                    <p>Matrícula: <?php echo $aluno->matricula; ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
</div>
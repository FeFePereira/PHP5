<?php include 'menu.php'; ?>
<div class="container mt-5">
    <h2>Cadastro de Aluno</h2>
    <form action="recebe.php" method="post">
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Nome:</label>
                <input type="text" name="nome" class="form-control" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Nascimento:</label>
                <input type="date" name="nascimento" class="form-control" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Curso:</label>
                <input type="text" name="curso" class="form-control" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Matrícula:</label>
                <input type="text" name="matricula" class="form-control" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Enviar</button>
    </form>
</div>
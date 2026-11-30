
<?php
require_once __DIR__ . '/../includes/header.php';
?>
<h1 class="titulo-principal mb-4">Nuevo diagnóstico</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="guardar.php" method="POST">
            <?php require __DIR__ . '/formulario.php'; ?>
        </form>

    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

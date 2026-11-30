
<?php
require_once __DIR__ . '/../config/conexion.php';
$sql = "SELECT * FROM diagnostico ORDER BY id_diagno ASC";
$resultado = mysqli_query($conexion, $sql);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="titulo-principal">Diagnósticos</h1>
    <a href="crear.php" class="btn btn-clinica">
        <i class="bi bi-plus-circle"></i> Nuevo diagnóstico
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descripción</th>
                    <th>Diagnóstico principal</th>
                    <th>Costo adicional</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?= $fila['id_diagno'] ?></td>
                        <td><?= htmlspecialchars($fila['descri_internacion']) ?></td>
                        <td><?= htmlspecialchars($fila['diagnostico_principal']) ?></td>
                        <td>$<?= number_format($fila['costo_adicional'], 2, ',', '.') ?></td>
                        <td>
                            <a href="editar.php?id=<?= $fila['id_diagno'] ?>"
                                class="btn btn-warning btn-sm">Editar</a>
                            <form action="eliminar.php" method="POST"
                                class="d-inline"
                                onsubmit="return confirm('¿Eliminar diagnóstico?')">
                                <input type="hidden" name="id"
                                    value="<?= $fila['id_diagno'] ?>">
                                <button class="btn btn-danger btn-sm">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($resultado) === 0): ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            No hay diagnósticos registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

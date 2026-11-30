
<?php
require_once __DIR__ . '/../config/conexion.php';

$sql = "SELECT p.*, d.diagnostico_principal
        FROM paciente p
        INNER JOIN diagnostico d ON p.id_diagno = d.id_diagno
        ORDER BY p.id_pac ASC";

$resultado = mysqli_query($conexion, $sql);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="titulo-principal">Pacientes</h1>
    <a href="crear.php" class="btn btn-clinica">
        <i class="bi bi-person-plus"></i> Nuevo paciente
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Diagnóstico</th>
                    <th>Obra social</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?= $fila['id_pac'] ?></td>
                        <td>
                            <?php if ($fila['foto'] !== 'sin_foto.png'): ?>
                                <img src="/assets/img/<?= rawurlencode($fila['foto']) ?>"
                                    width="50" height="50" alt="Paciente"
                                    class="rounded-circle object-fit-cover">
                            <?php else: ?>
                                <i class="bi bi-person-circle fs-2"></i>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($fila['nombre']) ?></td>
                        <td><?= htmlspecialchars($fila['apellido']) ?></td>
                        <td><?= htmlspecialchars($fila['diagnostico_principal']) ?></td>
                        <td><?= htmlspecialchars($fila['obra_social']) ?></td>
                        <td>
                            <a href="editar.php?id=<?= $fila['id_pac'] ?>"
                                class="btn btn-warning btn-sm">Editar</a>
                            <form action="eliminar.php" method="POST"
                                class="d-inline"
                                onsubmit="return confirm('¿Eliminar paciente?')">
                                <input type="hidden" name="id" value="<?= $fila['id_pac'] ?>">
                                <button class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($resultado) === 0): ?>
                    <tr>
                        <td colspan="7" class="text-center">
                            No hay pacientes registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../config/conexion.php';
$sql = "SELECT c.*, p.nombre, p.apellido, d.diagnostico_principal
        FROM consulta c
        INNER JOIN paciente p 
        ON c.id_pac = p.id_pac
        INNER JOIN diagnostico d
        ON p.id_diagno = d.id_diagno
        ORDER BY c.id_consulta ASC";

$resultado = mysqli_query($conexion, $sql);

$colores = ['baja' => 'success', 'media' => 'warning', 'alta' => 'danger'];
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="titulo-principal">Consultas</h1>
    <a href="crear.php" class="btn btn-clinica">
        <i class="bi bi-plus-circle"></i> Nueva consulta
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Paciente</th>
                    <th>Diagnóstico</th>
                    <th>Monto total</th>
                    <th>Urgencia</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?= $fila['id_consulta'] ?></td>
                        <td><?= htmlspecialchars($fila['nombre'].' '.$fila['apellido']) ?></td>
                        <td><?= htmlspecialchars($fila['diagnostico_principal']) ?></td>
                        <td>$<?= number_format($fila['monto_total'], 2, ',', '.') ?></td>
                        <td>
                            <span class="badge bg-<?= $colores[$fila['nivel_urgencia']] ?? 'secondary' ?>">
                                <?= htmlspecialchars(ucfirst($fila['nivel_urgencia'])) ?>
                            </span>
                        </td>
                        <td>
                            <a href="editar.php?id=<?= $fila['id_consulta'] ?>"
                                class="btn btn-warning btn-sm">Editar</a>
                            <a href="eliminar.php?id=<?= $fila['id_consulta'] ?>"
                                class="btn btn-danger btn-sm">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($resultado) === 0): ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            No hay consultas registradas.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
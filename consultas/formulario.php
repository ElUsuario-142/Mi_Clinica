<div class="mb-3">
    <label for="id_pac" class="form-label">Paciente</label>

    <select name="id_pac" id="id_pac" class="form-select" required>

        <option value="">Seleccione un paciente</option>

        <?php while ($p = mysqli_fetch_assoc($pacientes)): ?>
            <option value="<?= $p['id_pac'] ?>"
                <?= ($consulta['id_pac'] ?? '') == $p['id_pac']
                    ? 'selected' : '' ?>>

                <?= htmlspecialchars($p['nombre'].' '.$p['apellido']) ?>
                - <?= htmlspecialchars($p['diagnostico_principal']) ?>

            </option>
        <?php endwhile; ?>

    </select>
</div>

<div class="mb-3">
    <label for="monto_total" class="form-label">Monto total</label>

    <input type="number" name="monto_total" id="monto_total"
        class="form-control" min="0" step="0.01"
        value="<?= htmlspecialchars((string) ($consulta['monto_total'] ?? '')) ?>"
        required>
</div>

<div class="mb-3">
    <label for="nivel_urgencia" class="form-label">Nivel de urgencia</label>

    <select name="nivel_urgencia" id="nivel_urgencia"
        class="form-select" required>

        <?php foreach (['baja', 'media', 'alta'] as $nivel): ?>
            <option value="<?= $nivel ?>"
                <?= ($consulta['nivel_urgencia'] ?? 'baja') === $nivel
                    ? 'selected' : '' ?>>
                <?= ucfirst($nivel) ?>
            </option>
        <?php endforeach; ?>

    </select>
</div>

<button type="submit" class="btn btn-clinica">
    <i class="bi bi-floppy"></i> Guardar
</button>

<a href="index.php" class="btn btn-secondary">Cancelar</a>
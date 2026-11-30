
<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" name="nombre" id="nombre"
        class="form-control" maxlength="50"
        value="<?= htmlspecialchars($paciente['nombre'] ?? '') ?>"
        required>
</div>

<div class="mb-3">
    <label for="apellido" class="form-label">Apellido</label>
    <input type="text" name="apellido" id="apellido"
        class="form-control" maxlength="50"
        value="<?= htmlspecialchars($paciente['apellido'] ?? '') ?>"
        required>
</div>

<div class="mb-3">
    <label for="id_diagno" class="form-label">Diagnóstico</label>
    <select name="id_diagno" id="id_diagno"
        class="form-select" required>

        <option value="">Seleccione un diagnóstico</option>

        <?php while ($d = mysqli_fetch_assoc($diagnosticos)): ?>
            <option value="<?= $d['id_diagno'] ?>"
                <?= ($paciente['id_diagno'] ?? '') == $d['id_diagno']
                    ? 'selected' : '' ?>>
                <?= htmlspecialchars($d['diagnostico_principal']) ?>
            </option>
        <?php endwhile; ?>

    </select>
</div>

<div class="mb-3">
    <label for="obra_social" class="form-label">Obra social</label>
    <input type="text" name="obra_social" id="obra_social"
        class="form-control" maxlength="100"
        value="<?= htmlspecialchars($paciente['obra_social'] ?? 'ninguna') ?>"
        required>
</div>

<div class="mb-3">
    <label for="foto" class="form-label">Fotografía</label>
    <input type="file" name="foto" id="foto"
        class="form-control"
        accept="image/jpeg,image/png,image/webp">
    <small class="text-secondary">Opcional. Máximo 2 MB.</small>
</div>

<button type="submit" class="btn btn-clinica">
    <i class="bi bi-floppy"></i> Guardar
</button>

<a href="index.php" class="btn btn-secondary">Cancelar</a>

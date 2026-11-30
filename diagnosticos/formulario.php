
<div class="mb-3">
    <label for="descri_internacion" class="form-label">
        Descripción de internación
    </label>
    <textarea name="descri_internacion" id="descri_internacion"
        class="form-control" rows="4"
        required><?= htmlspecialchars($diagnostico['descri_internacion'] ?? '') ?></textarea>
</div>
<div class="mb-3">
    <label for="diagnostico_principal" class="form-label">
        Diagnóstico principal
    </label>
    <input type="text" name="diagnostico_principal"
        id="diagnostico_principal" class="form-control"
        maxlength="100"
        value="<?= htmlspecialchars($diagnostico['diagnostico_principal'] ?? 'en curso') ?>"
        required>
</div>
<div class="mb-3">
    <label for="costo_adicional" class="form-label">
        Costo adicional
    </label>
    <input type="number" name="costo_adicional"
        id="costo_adicional" class="form-control"
        min="0" step="0.01"
        value="<?= htmlspecialchars((string) ($diagnostico['costo_adicional'] ?? 0)) ?>"
        required>
</div>
<button type="submit" class="btn btn-clinica">
    <i class="bi bi-floppy"></i> Guardar
</button>
<a href="index.php" class="btn btn-secondary">
    Cancelar
</a>

<?php
use App\Core\Security;

$isEdit = $product !== null;
$action = $isEdit ? '/admin/productos/' . (int) $product['id'] . '/actualizar' : '/admin/productos';
?>
<div class="breadcrumb">
    <a href="/admin">Panel Administrativo</a> / <span><?= $isEdit ? 'Editar Producto' : 'Nuevo Producto' ?></span>
</div>

<div class="card form-card">
    <h1><?= $isEdit ? 'Editar Producto' : 'Crear Nuevo Producto' ?></h1>

    <form action="<?= $action ?>" method="POST" class="form-stack">
        <?= Security::csrfField() ?>

        <div class="form-group">
            <label for="name">Nombre del producto</label>
            <input id="name" type="text" name="name" required value="<?= Security::e($product['name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="category_id">Categoría</label>
            <select id="category_id" name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>"
                        <?= isset($product['category_id']) && (int) $product['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
                        <?= Security::e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Precio (S/)</label>
                <input id="price" type="number" step="0.01" min="0" name="price" required
                       value="<?= Security::e(isset($product['price']) ? (string) $product['price'] : '') ?>">
            </div>
            <div class="form-group">
                <label for="stock">Stock disponible</label>
                <input id="stock" type="number" min="0" name="stock" required
                       value="<?= Security::e(isset($product['stock']) ? (string) $product['stock'] : '0') ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="image_url">URL de imagen</label>
            <input id="image_url" type="url" name="image_url" placeholder="https://..."
                   value="<?= Security::e($product['image_url'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description" rows="4" required><?= Security::e($product['description'] ?? '') ?></textarea>
        </div>

        <label class="checkbox-label">
            <input type="checkbox" name="is_active" value="1"
                   <?= !$isEdit || (int) ($product['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
            Producto activo en catálogo
        </label>

        <div class="summary-actions">
            <a href="/admin" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Guardar Cambios' : 'Crear Producto' ?></button>
        </div>
    </form>
</div>

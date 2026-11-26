<?php
use App\Core\Security;
?>
<div class="admin-header">
    <h1 class="page-title">Panel Administrativo</h1>
    <a href="/admin/productos/nuevo" class="btn btn-primary">+ Nuevo Producto</a>
</div>

<section class="stats-grid">
    <div class="card stat-card">
        <span class="muted">Productos Activos</span>
        <strong><?= (int) $stats['total_products'] ?></strong>
    </div>
    <div class="card stat-card">
        <span class="muted">Pedidos Totales</span>
        <strong><?= (int) $stats['total_orders'] ?></strong>
    </div>
    <div class="card stat-card">
        <span class="muted">Ingresos (no cancelados)</span>
        <strong>S/ <?= number_format((float) $stats['total_revenue'], 2) ?></strong>
    </div>
</section>

<section class="card admin-section">
    <h2>Gestión de Productos</h2>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>#<?= (int) $p['id'] ?></td>
                        <td><?= Security::e($p['name']) ?></td>
                        <td><?= Security::e($p['category_name']) ?></td>
                        <td>S/ <?= number_format((float) $p['price'], 2) ?></td>
                        <td><?= (int) $p['stock'] ?></td>
                        <td><?= (int) $p['is_active'] === 1 ? 'Activo' : 'Inactivo' ?></td>
                        <td class="actions-cell">
                            <a href="/admin/productos/<?= (int) $p['id'] ?>/editar" class="btn btn-secondary btn-sm">Editar</a>
                            <form action="/admin/productos/<?= (int) $p['id'] ?>/eliminar" method="POST" class="inline-form"
                                  onsubmit="return confirm('¿Desactivar este producto?');">
                                <?= Security::csrfField() ?>
                                <button type="submit" class="btn btn-danger btn-sm">Desactivar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="card admin-section">
    <h2>Pedidos Recientes</h2>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Actualizar</th>
                    <th>Detalle</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td>#<?= (int) $o['id'] ?></td>
                        <td><?= Security::e($o['customer_name']) ?> (<?= Security::e($o['customer_email']) ?>)</td>
                        <td>S/ <?= number_format((float) $o['total_amount'], 2) ?></td>
                        <td><span class="status status-<?= Security::e($o['status']) ?>"><?= Security::e($o['status']) ?></span></td>
                        <td>
                            <form action="/admin/pedidos/<?= (int) $o['id'] ?>/estado" method="POST" class="inline-form">
                                <?= Security::csrfField() ?>
                                <select name="status">
                                    <?php foreach (['pending', 'paid', 'shipped', 'delivered', 'cancelled'] as $st): ?>
                                        <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-secondary btn-sm">Guardar</button>
                            </form>
                        </td>
                        <td><a href="/mis-pedidos/<?= (int) $o['id'] ?>" class="btn btn-secondary btn-sm">Ver</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

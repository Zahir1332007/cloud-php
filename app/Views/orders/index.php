<?php
use App\Core\Security;
?>
<h1 class="page-title">Mis Pedidos</h1>

<?php if (empty($orders)): ?>
    <div class="empty-state card">
        <h2>Aún no has realizado pedidos</h2>
        <p>Cuando realices una compra, aparecerá aquí.</p>
        <a href="/" class="btn btn-primary">Explorar catálogo</a>
    </div>
<?php else: ?>
    <div class="card table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Total</th>
                    <th>Detalle</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong>#<?= (int) $order['id'] ?></strong></td>
                        <td><?= Security::e($order['created_at']) ?></td>
                        <td><span class="status status-<?= Security::e($order['status']) ?>"><?= Security::e($order['status']) ?></span></td>
                        <td>S/ <?= number_format((float) $order['total_amount'], 2) ?></td>
                        <td><a href="/mis-pedidos/<?= (int) $order['id'] ?>" class="btn btn-secondary btn-sm">Ver</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

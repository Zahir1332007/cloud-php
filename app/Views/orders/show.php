<?php
use App\Core\Security;
?>
<div class="breadcrumb">
    <a href="/mis-pedidos">Mis Pedidos</a> / <span>Pedido #<?= (int) $order['id'] ?></span>
</div>

<div class="card order-detail">
    <div class="order-header">
        <div>
            <h1>Pedido #<?= (int) $order['id'] ?></h1>
            <p class="muted">Realizado el <?= Security::e($order['created_at']) ?></p>
        </div>
        <span class="status status-<?= Security::e($order['status']) ?>"><?= Security::e($order['status']) ?></span>
    </div>

    <div class="order-shipping">
        <h3>Datos de Envío</h3>
        <p><strong>Destinatario:</strong> <?= Security::e($order['shipping_name']) ?></p>
        <p><strong>Dirección:</strong> <?= Security::e($order['shipping_address']) ?></p>
        <p><strong>Teléfono:</strong> <?= Security::e($order['shipping_phone']) ?></p>
        <?php if (!empty($order['notes'])): ?>
            <p><strong>Notas:</strong> <?= Security::e($order['notes']) ?></p>
        <?php endif; ?>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio unitario</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td><?= Security::e($item['product_name']) ?></td>
                        <td>S/ <?= number_format((float) $item['unit_price'], 2) ?></td>
                        <td><?= (int) $item['quantity'] ?></td>
                        <td>S/ <?= number_format((float) $item['unit_price'] * (int) $item['quantity'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="summary-final" style="margin-top: 1.25rem;">
        <span>Total del Pedido</span>
        <strong>S/ <?= number_format((float) $order['total_amount'], 2) ?></strong>
    </div>
</div>

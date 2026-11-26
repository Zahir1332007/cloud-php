<?php
use App\Core\Security;
?>
<h1 class="page-title">Finalizar Compra</h1>

<div class="checkout-grid">
    <div class="card">
        <h2>Datos de Envío</h2>
        <form action="/checkout" method="POST" class="form-stack">
            <?= Security::csrfField() ?>
            <div class="form-group">
                <label for="shipping_name">Nombre completo</label>
                <input id="shipping_name" type="text" name="shipping_name" required
                       value="<?= Security::e($user['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="shipping_address">Dirección de entrega</label>
                <input id="shipping_address" type="text" name="shipping_address" required
                       value="<?= Security::e($user['address'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="shipping_phone">Teléfono de contacto</label>
                <input id="shipping_phone" type="text" name="shipping_phone" required
                       value="<?= Security::e($user['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="notes">Notas adicionales (opcional)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Referencia o horario de entrega..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Confirmar Pedido</button>
        </form>
    </div>

    <div class="card">
        <h2>Resumen del Pedido</h2>
        <ul class="summary-list">
            <?php foreach ($cart as $item): ?>
                <li>
                    <span><?= Security::e($item['name']) ?> &times; <?= (int) $item['quantity'] ?></span>
                    <strong>S/ <?= number_format((float) $item['price'] * (int) $item['quantity'], 2) ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="summary-divider"></div>
        <div class="summary-final">
            <span>Total</span>
            <strong>S/ <?= number_format((float) $total, 2) ?></strong>
        </div>
    </div>
</div>

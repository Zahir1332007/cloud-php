<?php
use App\Core\Security;
?>
<h1 class="page-title">Carrito de Compras</h1>

<?php if (empty($cart)): ?>
    <div class="empty-state card">
        <h2>Tu carrito está vacío</h2>
        <p>Explora el catálogo para agregar productos.</p>
        <a href="/" class="btn btn-primary">Ir a la tienda</a>
    </div>
<?php else: ?>
    <div class="card table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $item): ?>
                    <tr>
                        <td>
                            <a href="/producto/<?= Security::e($item['slug']) ?>" class="table-product">
                                <?= Security::e($item['name']) ?>
                            </a>
                        </td>
                        <td>S/ <?= number_format((float) $item['price'], 2) ?></td>
                        <td>
                            <form action="/carrito/actualizar" method="POST" class="qty-form">
                                <?= Security::csrfField() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= (int) $item['stock'] ?>">
                                <button type="submit" class="btn btn-secondary btn-sm">Actualizar</button>
                            </form>
                        </td>
                        <td><strong>S/ <?= number_format((float) $item['price'] * (int) $item['quantity'], 2) ?></strong></td>
                        <td>
                            <form action="/carrito/eliminar" method="POST">
                                <?= Security::csrfField() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Quitar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="cart-summary card">
        <div>
            <span>Total a pagar:</span>
            <strong class="summary-total">S/ <?= number_format((float) $total, 2) ?></strong>
        </div>
        <div class="summary-actions">
            <a href="/" class="btn btn-secondary">Seguir comprando</a>
            <a href="/checkout" class="btn btn-primary">Proceder al pago</a>
        </div>
    </div>
<?php endif; ?>

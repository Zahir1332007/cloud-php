<?php
use App\Core\Security;
?>
<div class="breadcrumb">
    <a href="/">Catálogo</a> /
    <a href="/?categoria=<?= Security::e($product['category_slug']) ?>"><?= Security::e($product['category_name']) ?></a> /
    <span><?= Security::e($product['name']) ?></span>
</div>

<section class="product-detail card">
    <div class="detail-image">
        <img src="<?= Security::e($product['image_url'] ?: 'https://via.placeholder.com/600x400?text=Producto') ?>"
             alt="<?= Security::e($product['name']) ?>">
    </div>
    <div class="detail-info">
        <span class="product-category"><?= Security::e($product['category_name']) ?></span>
        <h1><?= Security::e($product['name']) ?></h1>
        <p class="detail-price">S/ <?= number_format((float) $product['price'], 2) ?></p>
        <p class="detail-desc"><?= nl2br(Security::e($product['description'])) ?></p>

        <p class="stock <?= (int) $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
            <?= (int) $product['stock'] > 0 ? 'Disponible: ' . (int) $product['stock'] . ' unidades' : 'Producto agotado' ?>
        </p>

        <?php if ((int) $product['stock'] > 0): ?>
            <form action="/carrito/agregar" method="POST" class="detail-form">
                <?= Security::csrfField() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <label for="qty">Cantidad:</label>
                <input id="qty" type="number" name="quantity" value="1" min="1" max="<?= (int) $product['stock'] ?>">
                <button type="submit" class="btn btn-primary">Agregar al carrito</button>
            </form>
        <?php endif; ?>
    </div>
</section>

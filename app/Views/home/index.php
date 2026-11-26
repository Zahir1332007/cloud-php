<?php
use App\Core\Security;
?>
<section class="hero">
    <div class="hero-content">
        <span class="hero-tag">Envíos a todo el país</span>
        <h1>Tecnología y equipamiento seleccionado para tu día a día</h1>
        <p>Explora nuestro catálogo actualizado en tiempo real con stock garantizado.</p>
    </div>
</section>

<section class="filters-bar">
    <a href="/" class="chip <?= empty($activeCategory) ? 'active' : '' ?>">Todos</a>
    <?php foreach ($categories as $cat): ?>
        <a href="/?categoria=<?= Security::e($cat['slug']) ?>"
           class="chip <?= $activeCategory === $cat['slug'] ? 'active' : '' ?>">
            <?= Security::e($cat['name']) ?>
        </a>
    <?php endforeach; ?>
</section>

<?php if (empty($products)): ?>
    <div class="empty-state">
        <h2>No se encontraron productos</h2>
        <p>Prueba con otra categoría o término de búsqueda.</p>
        <a href="/" class="btn btn-secondary">Ver todo el catálogo</a>
    </div>
<?php else: ?>
    <section class="product-grid">
        <?php foreach ($products as $product): ?>
            <article class="card product-card">
                <a href="/producto/<?= Security::e($product['slug']) ?>" class="product-img-wrap">
                    <img src="<?= Security::e($product['image_url'] ?: 'https://via.placeholder.com/600x400?text=Producto') ?>"
                         alt="<?= Security::e($product['name']) ?>" loading="lazy">
                </a>
                <div class="product-body">
                    <span class="product-category"><?= Security::e($product['category_name']) ?></span>
                    <h3 class="product-title">
                        <a href="/producto/<?= Security::e($product['slug']) ?>">
                            <?= Security::e($product['name']) ?>
                        </a>
                    </h3>
                    <div class="product-meta">
                        <span class="price">S/ <?= number_format((float) $product['price'], 2) ?></span>
                        <span class="stock <?= (int) $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                            <?= (int) $product['stock'] > 0 ? 'Stock: ' . (int) $product['stock'] : 'Agotado' ?>
                        </span>
                    </div>
                    <form action="/carrito/agregar" method="POST" class="add-cart-form">
                        <?= Security::csrfField() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-primary btn-block" <?= (int) $product['stock'] <= 0 ? 'disabled' : '' ?>>
                            <?= (int) $product['stock'] > 0 ? 'Agregar al carrito' : 'Sin stock' ?>
                        </button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

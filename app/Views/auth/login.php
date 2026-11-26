<?php
use App\Core\Security;
?>
<div class="auth-wrap">
    <div class="card auth-card">
        <h1>Iniciar Sesión</h1>
        <p class="muted">Accede para gestionar tus compras y pedidos.</p>

        <form action="/login" method="POST" class="form-stack">
            <?= Security::csrfField() ?>
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" required placeholder="tu@correo.com">
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
        </form>

        <p class="auth-footer">
            ¿No tienes cuenta? <a href="/registro">Regístrate aquí</a>
        </p>
    </div>
</div>

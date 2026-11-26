<?php
use App\Core\Security;
?>
<div class="auth-wrap">
    <div class="card auth-card">
        <h1>Crear Cuenta</h1>
        <p class="muted">Regístrate para realizar pedidos rápidamente.</p>

        <form action="/registro" method="POST" class="form-stack">
            <?= Security::csrfField() ?>
            <div class="form-group">
                <label for="name">Nombre completo</label>
                <input id="name" type="text" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña (mín. 6 caracteres)</label>
                <input id="password" type="password" name="password" minlength="6" required>
            </div>
            <div class="form-group">
                <label for="phone">Teléfono</label>
                <input id="phone" type="text" name="phone">
            </div>
            <div class="form-group">
                <label for="address">Dirección de envío</label>
                <input id="address" type="text" name="address">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Registrarme</button>
        </form>

        <p class="auth-footer">
            ¿Ya tienes cuenta? <a href="/login">Inicia sesión</a>
        </p>
    </div>
</div>

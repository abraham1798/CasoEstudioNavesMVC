<section class="panel login-caja">
    <h1>Ingreso al centro de mando</h1>
    <?php if ($error): ?>
        <p class="error" role="alert">El usuario o la clave son incorrectos.</p>
    <?php endif; ?>
    <form method="post" action="index.php?c=login&amp;a=autenticar">
        <label for="usuario">Usuario</label>
        <input type="text" name="usuario" id="usuario" maxlength="50" autocomplete="username" required>
        <label for="clave">Clave</label>
        <input type="password" name="clave" id="clave" autocomplete="current-password" required>
        <p><button type="submit">Ingresar</button></p>
    </form>
</section>

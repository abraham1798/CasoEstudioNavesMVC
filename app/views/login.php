<section class="panel login-caja">
    <h1>Federacion Galactica</h1>
    <p>Ingrese sus credenciales para acceder al centro de mando.</p>
    <?php if (!empty($error)): ?>
        <p class="error"><?php echo htmlspecialchars($detalle ?? "Usuario o clave incorrectos", ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>
    <form method="post" action="index.php?c=login&amp;a=autenticar">
        <label>Usuario
            <input type="text" name="usuario" id="usuario" maxlength="50" required>
        </label>
        <label>Clave
            <input type="password" name="clave" id="clave" required>
        </label>
        <p>
            <button type="submit">Ingresar</button>
        </p>
    </form>
</section>

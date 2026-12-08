<section class="panel mision-caja">
    <h1>Asignación de misión</h1>
    <?php if (empty($disponibles)): ?>
        <p role="status">No hay naves disponibles para asignar una misión.</p>
        <a href="index.php?c=naves&amp;a=index">Volver a la consulta</a>
    <?php else: ?>
        <form id="form-mision" method="post" action="index.php?c=naves&amp;a=asignar">
            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION["token"], ENT_QUOTES, "UTF-8") ?>">
            <label for="nave">Nave disponible</label>
            <select id="nave" name="id" aria-describedby="error-id" required>
                <option value="">Seleccioná una nave</option>
                <?php foreach ($disponibles as $nave): ?>
                    <option value="<?= (int) $nave["IDNAVE"] ?>"><?= htmlspecialchars($nave["NOMBRENAVE"], ENT_QUOTES, "UTF-8") ?></option>
                <?php endforeach; ?>
            </select>
            <small id="error-id" class="campo-error" aria-live="polite"></small>

            <label for="piloto">Piloto asignado</label>
            <input type="text" id="piloto" name="piloto" maxlength="50" aria-describedby="error-piloto" required>
            <small id="error-piloto" class="campo-error" aria-live="polite"></small>

            <label for="destino">Destino</label>
            <input type="text" id="destino" name="destino" maxlength="50" aria-describedby="error-destino" required>
            <small id="error-destino" class="campo-error" aria-live="polite"></small>

            <div class="fecha">
                <strong>Fecha del sistema</strong>
                <time datetime="<?= str_replace(" ", "T", $fechaSistema) ?>"><?= htmlspecialchars($fechaSistema, ENT_QUOTES, "UTF-8") ?></time>
                <small>Al confirmar se guardará la hora de ese momento.</small>
            </div>
            <div class="acciones">
                <button type="submit" id="asignar">Asignar misión</button>
                <a href="index.php?c=naves&amp;a=index">Volver a la consulta</a>
            </div>
            <p id="aviso-mision" class="mensaje" role="status"></p>
        </form>
        <script src="public/js/mision.js" defer></script>
    <?php endif; ?>
</section>

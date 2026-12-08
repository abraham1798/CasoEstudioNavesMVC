<section class="panel">
    <h1>Consulta de naves</h1>
    <?php if ($aviso !== ""): ?>
        <p class="ok" role="status"><?= htmlspecialchars($aviso, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <form id="filtros" class="filtros" role="search">
        <div>
            <label for="nombre">Buscar por nombre</label>
            <input type="search" id="nombre" name="nombre" maxlength="50" placeholder="Ej. Nebula">
        </div>
        <div>
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                <option value="">Todos los estados</option>
                <?php foreach ($estados as $estado): ?>
                    <option><?= htmlspecialchars($estado, ENT_QUOTES, "UTF-8") ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="button" id="limpiar" class="secundario">Limpiar filtros</button>
    </form>
    <p id="resumen" class="mensaje" role="status">Consultando naves…</p>
    <div class="tabla-scroll" role="region" aria-label="Inventario de naves" tabindex="0">
        <table>
            <caption class="solo-lectura">Inventario de naves, con las disponibles primero</caption>
            <thead>
                <tr>
                    <th scope="col">Nombre</th><th scope="col">Modelo</th>
                    <th scope="col">Capacidad</th><th scope="col">Estado</th>
                    <th scope="col">Piloto</th><th scope="col">Destino</th>
                    <th scope="col">Fecha de salida</th>
                </tr>
            </thead>
            <tbody id="filas-naves"></tbody>
        </table>
    </div>
</section>
<script src="public/js/consulta.js" defer></script>

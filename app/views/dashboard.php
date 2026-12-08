<section class="panel">
    <h1>Centro de mando</h1>
    <p>Bienvenido, <strong><?= htmlspecialchars($_SESSION["usuario"]["NOMBRECOMPLETO"], ENT_QUOTES, "UTF-8") ?></strong>.</p>
    <div class="acciones">
        <a class="boton" href="index.php?c=naves&amp;a=index">Consultar naves</a>
        <a class="boton secundario" href="index.php?c=naves&amp;a=mision">Asignar una misión</a>
    </div>
    <div class="cuatro-ideas">
        <article><h2>Disponible</h2><p>La nave puede recibir una misión.</p></article>
        <article><h2>En misión</h2><p>Hay un piloto y un destino asignados.</p></article>
        <article><h2>Mantenimiento</h2><p>La nave está fuera de servicio.</p></article>
    </div>
</section>

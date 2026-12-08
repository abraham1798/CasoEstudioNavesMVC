<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") ?> · Federación Galáctica</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>
    <header class="barra">
        <div>Federación Galáctica · <strong>Administración de naves</strong></div>
        <?php if (isset($_SESSION["usuario"])): ?>
            <nav aria-label="Menú principal">
                <a href="index.php?c=dashboard&amp;a=index">Centro de mando</a>
                <a href="index.php?c=naves&amp;a=index">Consulta de naves</a>
                <a href="index.php?c=naves&amp;a=mision">Asignación de misión</a>
                <form method="post" action="index.php?c=login&amp;a=salir">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION["token"], ENT_QUOTES, "UTF-8") ?>">
                    <button type="submit">Cerrar sesión</button>
                </form>
            </nav>
        <?php endif; ?>
    </header>
    <main class="contenedor">
        <?= $contenido ?>
    </main>
</body>
</html>

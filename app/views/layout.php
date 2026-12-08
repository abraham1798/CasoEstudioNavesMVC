<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($titulo ?? "Federacion Galactica", ENT_QUOTES, "UTF-8"); ?></title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>
    <header class="barra">
        <div>SC-502 · Caso de Estudio #2 · <strong>Administracion de Naves</strong></div>
        <nav>
            <a href="index.php?c=login&amp;a=index">Ingreso</a>
            <a href="index.php?c=dashboard&amp;a=index">Dashboard</a>
            <!-- Estudiante: agregar Consulta de naves y Asignacion de mision -->
            <a href="index.php?c=login&amp;a=salir">Cerrar sesion</a>
        </nav>
    </header>
    <main class="contenedor">
        <?php echo $contenido; ?>
    </main>
</body>
</html>

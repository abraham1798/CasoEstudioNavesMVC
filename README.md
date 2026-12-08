# Caso de Estudio 2 · Administración de naves espaciales

Universidad Fidélitas · SC-502 Ambiente Web Cliente/Servidor · Semana 14  
Entrega individual · 15 % del curso · 50 puntos · Hora indicada en el enunciado, 6:00 p. m.

El sistema permite iniciar sesión, consultar la flota de la Federación Galáctica y asignar una misión a una nave disponible. Se conserva la base MVC del profesor y se utilizan PHP, PDO, MySQL, CSS y JavaScript del navegador. El primer commit contiene la base original. El archivo `LEAME.txt` conserva las indicaciones de ese punto de partida.

## Mapa del proyecto

| Carpeta | Archivos | Qué hace esa parte |
|---|---|---|
| Raíz | `index.php` | Recibe las peticiones, comprueba la sesión y llama al controlador. |
| `app/config/` | `config.php`, `Database.php` | Define la conexión y abre PDO. |
| `app/controllers/` | `LoginController.php`, `DashboardController.php`, `NavesController.php` | Atienden el ingreso, el centro de mando y las operaciones de naves. |
| `app/models/` | `LoginModel.php`, `NavesModel.php` | Consultan el usuario y ejecutan los procedimientos de naves. |
| `app/views/` | `layout.php`, `login.php`, `dashboard.php`, `consulta.php`, `mision.php` | Presentan el menú, las pantallas y los formularios. |
| `public/js/` | `consulta.js`, `mision.js` | Filtran el inventario, validan el formulario y envían la asignación con Fetch. |
| `public/css/` | `estilos.css` | Adapta el menú, la tabla y el formulario al tamaño de la pantalla. |
| `sql/` | `01_base_profesor.sql`, `02_naves.sql` | Crean la base, el usuario de prueba, las naves y los dos procedimientos. |

## 1. Preparar Windows y abrir el proyecto

1. Instalá XAMPP para Windows con Apache, PHP, el servicio **MySQL** y phpMyAdmin. Instalá también Git y Visual Studio Code si todavía los necesitás. [XAMPP](https://www.apachefriends.org/es/index.html) · [Git](https://git-scm.com/downloads/win) · [VS Code](https://code.visualstudio.com/)
2. Extraé el ZIP. Copiá la carpeta que contiene `index.php` dentro de `C:\xampp\htdocs`. El archivo debe quedar en `C:\xampp\htdocs\CasoEstudioNavesMVC\index.php`. Si el instalador creó XAMPP en otra unidad, ajustá la ruta.
3. En VS Code elegí **Archivo → Abrir carpeta** y seleccioná `CasoEstudioNavesMVC`. Luego seleccioná **Terminal → Nuevo terminal**. En PowerShell, `Get-Location` te muestra la carpeta actual.
4. Ejecutá `git --version`, `git status` y `git log --oneline`. En la copia con historial verás la rama `main` y el commit de la base del profesor.

## 2. Crear y conectar el repositorio en GitHub

Si ya clonaste un repositorio que contiene el proyecto, `git remote -v` mostrará su dirección y podés pasar al apartado 3.

1. Iniciá sesión en GitHub y creá un repositorio llamado **CasoEstudioNavesMVC**. Para una entrega individual podés elegir **Private**. Dejá vacías las opciones de README, licencia y .gitignore porque esos archivos se administran desde tu carpeta. Copiá la URL HTTPS de tu nuevo repositorio. [Crear repositorio](https://github.com/new)
2. En la terminal de VS Code, configurá el nombre y correo que querés mostrar en tus próximos commits. El siguiente ejemplo configura únicamente este proyecto. Sustituí `TU_CORREO_DE_GITHUB` por tu correo de GitHub o tu dirección privada noreply.

   ```powershell
   git config user.name "Abraham Chinchilla Aguilar"
   git config user.email "TU_CORREO_DE_GITHUB"
   ```

   **Si estás aprendiendo desde una carpeta de código sin historial**, `git status` indicará que la carpeta todavía no es un repositorio. En ese caso, ejecutá primero `git init -b main`, configurá tu nombre y correo con los dos comandos anteriores, y después ejecutá `git add .` y `git commit -m "Agregar el proyecto de naves"`. La copia que ya muestra el historial puede pasar directamente al siguiente paso.

3. Conectá tu carpeta al repositorio vacío y subí la rama. Sustituí `TU_USUARIO` por tu usuario real o pegá la URL HTTPS que copiaste. Si Git abre una ventana del navegador, identificáte con la cuenta propietaria.

   ```powershell
   git remote add origin https://github.com/TU_USUARIO/CasoEstudioNavesMVC.git
   git push -u origin main
   ```

   `remote add` guarda la dirección del repositorio y `push -u` publica la rama y la enlaza con GitHub. Actualizá la página del repositorio y comprobá que aparezcan `app`, `public`, `sql` e `index.php`. Si es privado y la entrega se hace por enlace, verificá que el profesor tenga acceso.

4. Cuando sigás trabajando, `git pull --ff-only` trae los cambios remotos antes de editar. Después de un cambio, `git status` muestra lo modificado, `git add .` lo prepara, `git commit -m "Describir el cambio"` lo guarda en el historial y `git push` lo sube. [Guía oficial de GitHub](https://docs.github.com/es/migrations/importing-source-code/using-the-command-line-to-import-source-code/adding-locally-hosted-code-to-github)

## 3. Crear la base de datos y ejecutar

1. Abrí **XAMPP Control Panel** y pulsá **Start** junto a **Apache** y **MySQL**. El paquete XAMPP usa MariaDB bajo el botón **MySQL**. [Referencia de XAMPP para Windows](https://www.apachefriends.org/es/faq_windows.html)
2. Abrí [phpMyAdmin local](http://localhost/phpmyadmin/). Desde la página principal, entrá a **Importar**, seleccioná `sql/01_base_profesor.sql` y ejecutá la importación. El script crea `CasoEstudioNaves`, la tabla `Usuarios` y la cuenta de prueba.
3. Seleccioná `CasoEstudioNaves`, volvé a **Importar** y ejecutá `sql/02_naves.sql` completo. Crea `NavesSistema`, carga las tres naves y registra las rutinas `sp_consultar_naves` y `sp_asignar_mision`. Podés volver a importar los scripts conservando los registros y misiones existentes.
4. Con la configuración base, PHP usa `127.0.0.1`, usuario `root` y la clave local vacía de XAMPP. Si usás otras credenciales, copiá `app/config/config.php` a `app/config/config.local.php` y editá la copia. Git omite ese archivo. PHP necesita las extensiones `pdo_mysql` y `mbstring`.
5. Abrí la aplicación desde Apache, ingresá con **admin** y la clave **Galaxia2026**. Debe aparecer el centro de mando con el nombre **Comandante Admin**. [Abrir el proyecto local](http://localhost/CasoEstudioNavesMVC/)

## 4. Entender cómo se construye

1. **Diseñar los datos.** Cada fila de `NavesSistema` representa una nave y su misión actual. `IDNAVE` es la clave primaria. Piloto, destino y salida admiten `NULL` porque una nave disponible todavía no tiene misión. La tabla `Usuarios` ya viene en la base del profesor.
2. **Proteger el acceso.** `LoginModel` comprueba el hash con `password_verify`. Al acertar, `LoginController` guarda el usuario en `$_SESSION`. `index.php` exige esa sesión al abrir el dashboard, las vistas y las operaciones Fetch. Los formularios de misión y salida incluyen un token ligado a la sesión.
3. **Consultar naves.** Al escribir un nombre o elegir un estado, `consulta.js` envía ambos filtros a `index.php?c=naves&a=listar`. El controlador los valida. El modelo llama a `sp_consultar_naves`, que busca el texto dentro del nombre y ordena primero las disponibles. PHP devuelve JSON y JavaScript reemplaza las filas de la tabla.
4. **Asignar una misión.** La vista llena el selector con la misma consulta filtrada a `Disponible`. `mision.js` valida los campos, pide confirmación y envía un POST a `index.php?c=naves&a=asignar`. El controlador vuelve a validar, y el modelo llama a `sp_asignar_mision`.
5. **Comprobar el cambio.** El procedimiento guarda estado, piloto, destino y hora de la base en un solo `UPDATE`. Su condición `WHERE IDNAVE = p_id AND ESTADO = 'Disponible'` comprueba la disponibilidad en el momento de grabar. Si cambia una fila, PHP devuelve éxito en JSON y JavaScript regresa a la consulta. Si otro formulario se adelantó, se muestra el aviso y se conserva la primera asignación.

## 5. Probar la entrega

| Prueba | Qué deberías observar |
|---|---|
| En una ventana privada, abrí `index.php?c=dashboard` o `index.php?c=naves&a=mision` antes de ingresar. | Se abre el login. Una clave incorrecta muestra el error. |
| Ingresá y seleccioná **Consulta de naves** con la base recién creada. | Primero aparecen **Nebula X1** y **Orion V2**, disponibles. **Titan Z4** aparece en mantenimiento. |
| Escribí `ori`. Después seleccioná **Mantenimiento** sin borrar el texto. | Primero aparece Orion V2. Al combinar los filtros se muestra el mensaje de cero resultados. **Limpiar filtros** devuelve el inventario completo. |
| Abrí **Asignación de misión**. Intentá enviar el formulario vacío o con espacios en el piloto. | El selector muestra solo las dos naves disponibles. Los campos pendientes muestran un aviso. |
| Elegí **Nebula X1**, escribí **Ana Solís** y **Marte**. Cancelá la confirmación y luego repetí aceptándola. | Al cancelar, la nave sigue disponible. Al aceptar, se abre la consulta con piloto, destino, fecha y estado **En misión**. Nebula desaparece del selector. |
| Antes de asignar la última nave, abrí el formulario en dos pestañas. Confirmá esa nave en ambas. | La primera asignación queda guardada. La segunda muestra que la nave ya se ocupó. Cuando se agotan las naves, el formulario muestra un aviso. |
| Cerrá sesión y volvé a abrir una ruta del módulo. | Se vuelve a solicitar el ingreso. |

En la pestaña **SQL** de phpMyAdmin podés comprobar lo que se guardó con esta consulta de lectura.

```sql
USE CasoEstudioNaves;
SELECT NOMBRENAVE, ESTADO, PILOTOASIGNADO, DESTINO, FECHASALIDA
FROM NavesSistema
ORDER BY NOMBRENAVE;
```

## Revisión antes de entregar

| Rúbrica sugerida | Puntos | Dónde se comprueba |
|---|---:|---|
| Base de datos | 5 | Los dos scripts crean la base, la tabla con sus ocho campos y las tres naves. |
| Arquitectura MVC | 15 | `NavesController`, `NavesModel`, dos vistas nuevas y menú integrado. |
| Uso de Fetch | 10 | Consulta GET y asignación POST, ambas con `async/await` y respuesta JSON. |
| Validaciones JS/PHP | 10 | Estado permitido, búsqueda de hasta 50 caracteres, nave válida, piloto y destino obligatorios. |
| Procedimientos almacenados | 5 | Las dos rutinas se ejecutan desde el modelo. |
| UX dinámica y orden del código | 5 | Validación al editar, tabla dinámica, confirmación, errores legibles y redirección. |
| **Total** | **50** | **La entrega es individual.** |

Comprobá en tu equipo el ingreso, la importación y una asignación completa. Verificá también que el repositorio tenga los dos scripts y la última versión de tu código.

## Lo que deberías poder explicar al profesor

- ¿Qué parte atiende el controlador y cuál resuelve el modelo al filtrar por estado?
- ¿Dónde se conserva el usuario entre peticiones y qué pasa al cerrar sesión?
- ¿Cómo pasa la respuesta JSON de MySQL, a través de PHP, a una fila de la tabla?
- ¿Por qué el formulario valida en el navegador y PHP vuelve a validar al recibir el POST?
- ¿Qué evita que dos pestañas asignen la misma nave y por qué la fecha la genera la base?

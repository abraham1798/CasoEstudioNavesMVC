<<<<<<< HEAD
Administración de naves espaciales
Universidad Fidélitas · SC-502 Ambiente Web Cliente/Servidor · Caso de estudio 2

Aplicación en PHP y MySQL con arquitectura MVC para consultar la flota de la Federación Galáctica. Las naves se pueden buscar por nombre y filtrar por estado. Al asignar una misión a una nave disponible, el sistema registra el piloto, el destino y la fecha de salida.
Ejecución local
1. Iniciar Apache y MySQL en XAMPP.
2. En phpMyAdmin, importar sql/01_base_profesor.sql. Seleccionar la base CasoEstudioNaves e importar sql/02_naves.sql.
3. Revisar la conexión a MySQL en app/config/. El puerto predeterminado es 3306. En el entorno de desarrollo se utilizó 3307.
4. Desde la carpeta que contiene index.php, iniciar el servidor de PHP en PowerShell.
   & "C:\xampp\php\php.exe" -S 127.0.0.1:8080 -t .
5. Ingresar con el usuario admin y la clave de prueba Galaxia2026.
=======
# CasoEstudioNavesMVC
>>>>>>> origin/main

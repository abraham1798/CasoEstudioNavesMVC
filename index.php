<?php
require_once __DIR__ . "/app/config/Database.php";
require_once __DIR__ . "/app/controllers/LoginController.php";
require_once __DIR__ . "/app/controllers/DashboardController.php";
require_once __DIR__ . "/app/controllers/NavesController.php";

session_start(["cookie_httponly" => true, "cookie_samesite" => "Lax", "use_strict_mode" => true]);

function responderJson(array $datos, int $codigo = 200): void
{
    http_response_code($codigo);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function responderError(int $codigo, string $mensaje, bool $esApi): void
{
    if ($esApi) {
        responderJson(["mensaje" => $mensaje], $codigo);
    }
    http_response_code($codigo);
    header("Content-Type: text/plain; charset=utf-8");
    exit($mensaje);
}

$mapa = [
    "login" => ["clase" => "LoginController", "acciones" => ["index", "autenticar", "salir"]],
    "dashboard" => ["clase" => "DashboardController", "acciones" => ["index"]],
    "naves" => ["clase" => "NavesController", "acciones" => ["index", "listar", "mision", "asignar"]]
];

$nombre = $_GET["c"] ?? "login";
$controladorNombre = is_string($nombre) ? strtolower($nombre) : "";
$accion = $_GET["a"] ?? "index";
if (!isset($mapa[$controladorNombre]) || !in_array($accion, $mapa[$controladorNombre]["acciones"], true)) {
    responderError(404, "Recurso no encontrado.", false);
}

$esApi = $controladorNombre === "naves" && in_array($accion, ["listar", "asignar"], true);
$esPublica = $controladorNombre === "login" && $accion !== "salir";
if (!$esPublica && empty($_SESSION["usuario"])) {
    if ($esApi) {
        responderJson(["mensaje" => "La sesión terminó. Volvé a ingresar."], 401);
    }
    header("Location: index.php?c=login&a=index");
    exit;
}

$metodo = in_array($accion, ["autenticar", "salir", "asignar"], true) ? "POST" : "GET";
if ($_SERVER["REQUEST_METHOD"] !== $metodo) {
    header("Allow: " . $metodo);
    responderError(405, "Método no permitido.", $esApi);
}

// Los formularios que cambian datos deben pertenecer a la sesión abierta.
if (!$esPublica && $metodo === "POST") {
    $token = $_POST["token"] ?? null;
    if (!is_string($token) || !hash_equals($_SESSION["token"], $token)) {
        responderError(403, "Actualizá la página y volvé a confirmar la acción.", $esApi);
    }
}

try {
    $clase = $mapa[$controladorNombre]["clase"];
    $controlador = new $clase();
    $controlador->{$accion}();
} catch (PDOException $e) {
    error_log($e->getMessage());
    responderError(500, "Revisá la conexión a MySQL y la importación de los dos scripts SQL.", $esApi);
}

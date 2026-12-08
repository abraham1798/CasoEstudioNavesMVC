<?php
require_once __DIR__ . "/app/config/Database.php";
require_once __DIR__ . "/app/controllers/LoginController.php";
require_once __DIR__ . "/app/controllers/DashboardController.php";

$mapa = [
    "login" => [
        "clase" => "LoginController",
        "acciones" => ["index", "autenticar", "salir"]
    ],
    "dashboard" => [
        "clase" => "DashboardController",
        "acciones" => ["index"]
    ]
];

$controladorNombre = strtolower((string)($_GET["c"] ?? "login"));
$accion = (string)($_GET["a"] ?? "index");

if (
    !isset($mapa[$controladorNombre]) ||
    !in_array($accion, $mapa[$controladorNombre]["acciones"], true)
) {
    http_response_code(404);
    echo "Recurso no encontrado";
    exit;
}

$clase = $mapa[$controladorNombre]["clase"];
$controlador = new $clase();
$controlador->{$accion}();

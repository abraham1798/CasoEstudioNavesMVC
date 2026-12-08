<?php
require_once dirname(__DIR__) . "/models/LoginModel.php";

class LoginController
{
    private LoginModel $modelo;

    public function __construct()
    {
        $this->modelo = new LoginModel();
    }

    public function index(): void
    {
        if (isset($_SESSION["usuario"])) {
            header("Location: index.php?c=dashboard&a=index");
            exit;
        }
        $error = isset($_GET["error"]);
        $titulo = "Ingreso al sistema";
        ob_start();
        require dirname(__DIR__) . "/views/login.php";
        $contenido = ob_get_clean();
        require dirname(__DIR__) . "/views/layout.php";
    }

    public function autenticar(): void
    {
        $usuario = $_POST["usuario"] ?? "";
        $clave = $_POST["clave"] ?? "";
        $fila = null;
        if (is_string($usuario) && is_string($clave) && trim($usuario) !== "" && $clave !== "") {
            $fila = $this->modelo->autenticar(trim($usuario), $clave);
        }
        if ($fila === null) {
            header("Location: index.php?c=login&a=index&error=1", true, 303);
            exit;
        }

        session_regenerate_id(true);
        $_SESSION["usuario"] = $fila;
        $_SESSION["token"] = bin2hex(random_bytes(16));
        header("Location: index.php?c=dashboard&a=index", true, 303);
        exit;
    }

    public function salir(): void
    {
        $_SESSION = [];
        session_destroy();
        setcookie(session_name(), "", time() - 3600, session_get_cookie_params()["path"]);
        header("Location: index.php?c=login&a=index", true, 303);
        exit;
    }
}

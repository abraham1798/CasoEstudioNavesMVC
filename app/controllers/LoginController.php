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
        $error = isset($_GET["error"]);
        $this->render("login", [
            "titulo" => "Ingreso al sistema",
            "error" => $error
        ]);
    }

    public function autenticar(): void
    {
        if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST") {
            header("Location: index.php?c=login&a=index");
            exit;
        }

        $usuario = trim((string)($_POST["usuario"] ?? ""));
        $clave = (string)($_POST["clave"] ?? "");

        try {
            $fila = $this->modelo->autenticar($usuario, $clave);
        } catch (Throwable $e) {
            $this->render("login", [
                "titulo" => "Ingreso al sistema",
                "error" => true,
                "detalle" => "No fue posible conectar con la base de datos. Importe sql/01_base_profesor.sql."
            ]);
            return;
        }

        if ($fila === null) {
            header("Location: index.php?c=login&a=index&error=1");
            exit;
        }

        // Sin sesiones: el caso indica que el estudiante las implementara.
        header("Location: index.php?c=dashboard&a=index");
        exit;
    }

    public function salir(): void
    {
        header("Location: index.php?c=login&a=index");
        exit;
    }

    private function render(string $vista, array $datos = []): void
    {
        extract($datos);
        ob_start();
        require dirname(__DIR__) . "/views/" . $vista . ".php";
        $contenido = ob_get_clean();
        require dirname(__DIR__) . "/views/layout.php";
    }
}

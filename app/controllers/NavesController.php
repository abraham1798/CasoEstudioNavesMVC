<?php
require_once dirname(__DIR__) . "/models/NavesModel.php";

class NavesController
{
    private const ESTADOS = ["Disponible", "En misión", "Mantenimiento"];
    private NavesModel $modelo;

    public function __construct()
    {
        $this->modelo = new NavesModel();
    }

    public function index(): void
    {
        $estados = self::ESTADOS;
        $aviso = $_SESSION["aviso"] ?? "";
        unset($_SESSION["aviso"]);
        $titulo = "Consulta de naves";
        ob_start();
        require dirname(__DIR__) . "/views/consulta.php";
        $contenido = ob_get_clean();
        require dirname(__DIR__) . "/views/layout.php";
    }

    public function listar(): void
    {
        $estado = $_GET["estado"] ?? "";
        $nombre = $this->leerTexto($_GET["nombre"] ?? "");
        if ($estado !== "" && !in_array($estado, self::ESTADOS, true)) {
            responderJson(["mensaje" => "Seleccioná un estado de la lista."], 422);
        }
        if ($nombre === null) {
            responderJson(["mensaje" => "La búsqueda admite hasta 50 caracteres."], 422);
        }
        responderJson(["naves" => $this->modelo->consultar($estado, $nombre)]);
    }

    public function mision(): void
    {
        $disponibles = $this->modelo->consultar("Disponible");
        $fechaSistema = $this->modelo->fechaDelSistema();
        $titulo = "Asignación de misión";
        ob_start();
        require dirname(__DIR__) . "/views/mision.php";
        $contenido = ob_get_clean();
        require dirname(__DIR__) . "/views/layout.php";
    }

    public function asignar(): void
    {
        $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        $piloto = $this->leerTexto($_POST["piloto"] ?? null);
        $destino = $this->leerTexto($_POST["destino"] ?? null);

        if ($id === false) {
            responderJson(["mensaje" => "Seleccioná una nave válida."], 422);
        }
        if ($piloto === null || $piloto === "" || $destino === null || $destino === "") {
            responderJson(["mensaje" => "Piloto y destino deben tener entre 1 y 50 caracteres."], 422);
        }
        if (!$this->modelo->asignar($id, $piloto, $destino)) {
            responderJson(["mensaje" => "La nave ya no está disponible. Elegí otra nave."], 409);
        }

        $_SESSION["aviso"] = "Misión asignada a " . $piloto . " con destino a " . $destino . ".";
        responderJson(["mensaje" => "Misión registrada."]);
    }

    // Un texto vacío permite consultar todas las naves. En la misión es obligatorio.
    private function leerTexto($valor): ?string
    {
        if (!is_string($valor) || !mb_check_encoding($valor, "UTF-8")) {
            return null;
        }
        $texto = trim($valor);
        return mb_strlen($texto, "UTF-8") <= 50 ? $texto : null;
    }
}

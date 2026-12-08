<?php
require_once dirname(__DIR__) . "/config/Database.php";

class NavesModel
{
    public function consultar(string $estado = "", string $nombre = ""): array
    {
        $consulta = Database::getConnection()->prepare("CALL sp_consultar_naves(?, ?)");
        $consulta->execute([$estado, $nombre]);
        $naves = $consulta->fetchAll();
        $consulta->closeCursor();
        return $naves;
    }

    public function fechaDelSistema(): string
    {
        return (string) Database::getConnection()->query("SELECT CURRENT_TIMESTAMP")->fetchColumn();
    }

    public function asignar(int $id, string $piloto, string $destino): bool
    {
        $consulta = Database::getConnection()->prepare("CALL sp_asignar_mision(?, ?, ?)");
        $consulta->execute([$id, $piloto, $destino]);
        $filasModificadas = (int) $consulta->fetchColumn();
        $consulta->closeCursor();
        return $filasModificadas === 1;
    }
}

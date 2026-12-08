<?php
require_once dirname(__DIR__) . "/config/Database.php";

class LoginModel
{
    public function autenticar(string $usuario, string $clave): ?array
    {
        $pdo = Database::getConnection();
        $consulta = $pdo->prepare(
            "SELECT IDUSUARIO, NOMBREUSUARIO, CLAVE, NOMBRECOMPLETO
             FROM Usuarios
             WHERE NOMBREUSUARIO = :usuario
             LIMIT 1"
        );
        $consulta->execute(["usuario" => $usuario]);
        $fila = $consulta->fetch();

        if ($fila === false) {
            return null;
        }

        if (!password_verify($clave, $fila["CLAVE"])) {
            return null;
        }

        unset($fila["CLAVE"]);
        return $fila;
    }
}

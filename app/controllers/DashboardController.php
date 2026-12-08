<?php

class DashboardController
{
    public function index(): void
    {
        $titulo = "Centro de mando";
        ob_start();
        require dirname(__DIR__) . "/views/dashboard.php";
        $contenido = ob_get_clean();
        require dirname(__DIR__) . "/views/layout.php";
    }
}

<?php
session_start();
require_once "globals.php";

spl_autoload_register(function ($clase) {

    $ruta = $_SERVER['DOCUMENT_ROOT'].'/'.str_replace('\\', '/', $clase) . '.php';
    if (file_exists($ruta)) {
        require_once $ruta;
    } else {
        error_log("No se encuentra la clase : $ruta");
    }
});

$controller = $_REQUEST['controller'] ?? "AuthController";
try {
    $controller = "controller\\$controller";
    $objeto = new $controller();
    $action = $_REQUEST['action'] ?? 'showLogin';
} catch (\Throwable $th) {
    $objeto = new controller\AuthController();
    $action = "showLogin";
}

try {
    $objeto->$action();
} catch (\Throwable $th) {
    $objeto = new controller\AuthController();
    $objeto->showLogin();
}
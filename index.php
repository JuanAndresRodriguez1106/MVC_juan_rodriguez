<?php


require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/mascotaController.php';
require_once __DIR__ . '/models/mascota.php';

$database = new Database();
$pdo = $database->conectar();

$mascotaModel = new mascota($pdo);
$mascotaController = new mascotaController($mascotaModel);


$action = $_GET['action'] ?? 'index';


switch ($action) {
    case 'crear':
        $mascotaController->crear();
        break;

    case 'editar':
        $mascotaController->editar();
        break;

    case 'eliminar':
        $mascotaController->eliminar();
        break;
        
    default:
        $mascotas = $mascotaModel->listar();
        require __DIR__ . '/views/mascotas/index.php';
        break;
}


?>
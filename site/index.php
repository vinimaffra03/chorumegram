<?php
require_once "controller/PontoController.php";

$controller = new PontoController();

$action = $_GET['action'] ?? 'home';

switch ($action) {
    case 'form':
        $controller->form();
        break;
    case 'salvar':
        $controller->salvar();
        break;
    case 'listar':
        $controller->listar();
        break;
    case 'mapa':
        $controller->mapa($_GET['id']);
        break;
    default:
        $controller->home();
}
?>
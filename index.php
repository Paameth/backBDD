<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/controllers/baseController.php';

$controller = new BaseController();

if (isset($_GET['action'])) {
    header('Content-Type: application/json');

    if ($_GET['action'] === 'client') {
        echo "je suis laa";
        echo json_encode($controller->getAllClients());
    } elseif ($_GET['action'] === 'commande') {
        echo json_encode($controller->getClientsWithOrders());
    } else {
        echo json_encode(['error' => 'Action non reconnue']);
        exit; 
    }
} else {
    // Sinon, affiche la page HTML (vue)
    require __DIR__ . '/views/index.html';
}

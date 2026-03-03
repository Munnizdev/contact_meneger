<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

require_once __DIR__ . '/../src/Controllers/ContactController.php';

$controller = new ContactController();

// Pegar a ação via GET
$action = $_GET['action'] ?? '';

// Dados recebidos do front
$requestData = $_POST;
$requestFiles = $_FILES;

try {
    switch ($action) {

        case 'list':
            echo json_encode($controller->index());
            break;

        case 'create':
            echo json_encode($controller->store($requestData, $requestFiles));
            break;

        case 'update':
            echo json_encode($controller->update($requestData, $requestFiles));
            break;

        case 'delete':
            echo json_encode($controller->delete($requestData['id'] ?? null));
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Ação inválida']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro inesperado: ' . $e->getMessage()]);
}
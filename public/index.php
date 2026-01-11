<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../controllers/PlanningController.php';

$controller = new PlanningController();

if (isset($_GET['action']) && $_GET['action'] === 'update') {
    $controller->update();
} else {
    $controller->index();
}

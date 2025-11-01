<?php
// public/index.php
// Entry point: dispatch to controllers by query strings: ?controller=game&action=index
$controller = $_GET['controller'] ?? 'game';
$action = $_GET['action'] ?? 'index';

$allowed = ['game', 'category'];

if (!in_array($controller, $allowed)) {
    $controller = 'game';
}

$ctrlFile = __DIR__ . '/../controllers/' . ucfirst($controller) . 'Controller.php';
if (file_exists($ctrlFile)) {
    require $ctrlFile;
} else {
    echo "Controller not found.";
}

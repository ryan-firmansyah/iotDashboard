<?php
// index.php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/apiController.php';
require_once __DIR__ . '/controllers/configController.php';

$controller = new ApiController($pdo);
$configController = new ConfigController($pdo);

// Ambil parameter route dari query string, misal ?route=api/data
$route = isset($_GET['route']) ? $_GET['route'] : '';

if ($route === 'api/data') {
    $controller->getDashboardData();
} elseif ($route === 'api/switch') {
    $controller->setSwitch();
} elseif ($route === 'api/simulate') {
    $controller->generateSimulatedData();
} elseif ($route === 'api/config') {
    $configController->getConfig();
} elseif ($route === 'api/config/add') {
    $configController->addCard();
} elseif ($route === 'api/config/delete') {
    $configController->deleteCard();
} elseif ($route === 'settings') {
    include __DIR__ . '/views/settings.php';
} elseif ($route === 'help') {
    include __DIR__ . '/views/help.php';
} else {
    include __DIR__ . '/views/dashboard.php';
}
?>
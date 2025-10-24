<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';

use Src\Router;
use Src\Controllers\UserController;

$router = new Router();
$userController = new UserController();

// Sesuaikan path agar cocok dengan URL penuh
$router->add('GET', '/api-php-native/public/api/v1/users', [$userController, 'index']);
$router->add('GET', '/api-php-native/public/api/v1/users/([0-9]+)', function($matches) use ($userController) {
    // ambil elemen kedua (karena $matches[1] adalah angka ID)
    $userController->show($matches[1]);
});


$router->run();

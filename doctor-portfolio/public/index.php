<?php

declare(strict_types=1);

use Core\Router;
use App\Controllers\PagesController;
use App\Controllers\ContactController;

spl_autoload_register(function ($class) {
    $prefixes = [
        'Core\\' => __DIR__ . '/../Core/',
        'App\\' => __DIR__ . '/../app/',
    ];
    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        $relativeClass = substr($class, $len);
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

$router = new Router();

$router->get('/', function () {
    return (new PagesController())->home();
});

$router->get('/about', function () {
    return (new PagesController())->about();
});

$router->get('/services', function () {
    return (new PagesController())->services();
});

$router->get('/contact', function () {
    return (new ContactController())->showForm();
});

$router->post('/contact', function () {
    return (new ContactController())->submit();
});

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
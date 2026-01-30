<?php
session_start();

require_once __DIR__ . '/../config/config.php';

// Autoload class trong app/
spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../app/' . str_replace('App\\', '', $class) . '.php';
    $path = str_replace('\\', '/', $path);
    if (file_exists($path)) {
        require_once $path;
    }
});

use App\Core\Router;

$router = new Router();

// Route trang chủ
$router->get('/', 'Client\\HomeController@index');
$router->get('/property/{slug}', 'Client\\PropertyController@show');
$router->post('/consultation/store', 'Client\\ConsultationController@store');

$router->get('/login', 'Client\\AuthController@loginForm');
$router->post('/login', 'Client\\AuthController@login');
$router->get('/logout', 'Client\\AuthController@logout');

$router->get('/admin', 'Admin\\DashboardController@index');
$router->get('/staff/consultations', 'Staff\\ConsultationController@index');


$router->dispatch();

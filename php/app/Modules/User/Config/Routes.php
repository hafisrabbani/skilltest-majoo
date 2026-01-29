<?php


use App\Modules\User\Controllers\UserController;
use App\Modules\User\Controllers\UserPageController;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->group('api/users', static function ($routes) {
    $routes->post('register', [UserController::class, 'register']);
    $routes->get('/', [UserController::class, 'index']);
    $routes->get('(:num)', [UserController::class, 'detail']);
});



$routes->get('users', [UserPageController::class, 'index']);
$routes->get('users/(:num)', [UserPageController::class, 'detail']);
<?php
declare(strict_types=1);

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\PostController;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;
use App\Middleware\OwnerMiddleware;
use App\Controllers\UserController;

return function (Router $router): void {
    // Públiques
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/posts', [PostController::class, 'index']);
    $router->get('/posts/{slug}', [PostController::class, 'show']);
    $router->get('/author/{id}', [PostController::class, 'byAuthor']);
    $router->get('/search', [PostController::class, 'search']);

    // Auth (guest)
    $router->get('/login', [AuthController::class, 'showLogin'], [GuestMiddleware::class]);
    $router->post('/login', [AuthController::class, 'login'], [GuestMiddleware::class]);
    $router->get('/register', [AuthController::class, 'showRegister'], [GuestMiddleware::class]);
    $router->post('/register', [AuthController::class, 'register'], [GuestMiddleware::class]);

    // Logout (auth)
    $router->post('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

    // Posts autenticat
    $router->get('/my-posts', [PostController::class, 'myPosts'], [AuthMiddleware::class]);

    // CRUD
    $router->get('/my-posts/create', [PostController::class, 'create'], [AuthMiddleware::class]);
    $router->post('/my-posts', [PostController::class, 'store'], [AuthMiddleware::class]);

    $router->get('/my-posts/{id}/edit', [PostController::class, 'edit'], [AuthMiddleware::class, OwnerMiddleware::class]);
    $router->post('/my-posts/{id}/update', [PostController::class, 'update'], [AuthMiddleware::class, OwnerMiddleware::class]);

    $router->post('/my-posts/{id}/delete', [PostController::class, 'delete'], [AuthMiddleware::class, OwnerMiddleware::class]);
    $router->post('/my-posts/{id}/publish', [PostController::class, 'publish'], [AuthMiddleware::class, OwnerMiddleware::class]);

    // Perfil usuari
    $router->get('/profile', [UserController::class, 'profile'], [AuthMiddleware::class]);
    $router->get('/profile/edit', [UserController::class, 'editProfile'], [AuthMiddleware::class]);
    $router->post('/profile/update', [UserController::class, 'updateProfile'], [AuthMiddleware::class]);
    $router->post('/profile/avatar', [UserController::class, 'uploadAvatar'], [AuthMiddleware::class]);

};

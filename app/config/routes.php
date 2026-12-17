<?php
use App\Middlewares\AuthMiddleware;
use App\Controllers\IndexController;


// Publiques
// Flight::route('GET /login',   [AuthController::class, 'showLogin']);
// Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /',  [IndexController::class, 'showIndex']);

// // Protegees (connexion requise)
// Flight::group('', function () {
//     Flight::route('GET /',                      [EtudiantController::class, 'index']);
//     Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
// }, [new AuthMiddleware()]);
    
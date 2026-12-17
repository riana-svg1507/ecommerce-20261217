<?php
use App\Middlewares\AuthMiddleware;
use App\Controllers\IndexController;


// Publiques
// Flight::route('GET /login',   [AuthController::class, 'showLogin']);
// Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::render('partials/header', ['categories' => $cats], 'header');
Flight::render('partials/footer', [], 'footer');
Flight::render('home', [], 'contenu');
Flight::render('layout', ['titre' => 'Accueil']);

// // Protegees (connexion requise)
// Flight::group('', function () {
//     Flight::route('GET /',                      [EtudiantController::class, 'index']);
//     Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
// }, [new AuthMiddleware()]);
    
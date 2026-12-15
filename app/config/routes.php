<?php
use App\Controllers\AuthController;
use App\Controllers\MotoController;
use App\Controllers\PageController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /', [MotoController::class, 'index']);
    Flight::route('GET /formulaire', [PageController::class, 'formulaire']);
    Flight::route('POST /formulaire', [PageController::class, 'insertTournee']);
    Flight::route('GET /infoMoto',[PageController::class,'showInfo']);
    Flight::route('POST /infoMoto',[PageController::class,'insertPanne']);
    Flight::route('GET /panne',[PageController::class,'showPanne']);
}, [new AuthMiddleware()]);

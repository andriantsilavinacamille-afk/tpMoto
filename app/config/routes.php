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
    // affichage des liste de motos
    Flight::route('GET /', [MotoController::class, 'index']);

    // redirection vers la formulaire de saisie de tournee
    Flight::route('GET /formulaire', [PageController::class, 'formulaire']);

    // redirection vers la fonction qui insere la tournee dans la base de donne
    Flight::route('POST /formulaire', [PageController::class, 'insertTournee']);

    //affichage des informations sur une moto
    Flight::route('GET /infoMoto',[PageController::class,'showInfo']);

    //insertion d'une periode de panne d'une moto
    Flight::route('POST /infoMoto',[PageController::class,'insertPanne']);

    // affichage des pourcentages de panne de chaque moto par mois   
    Flight::route('GET /panne',[PageController::class,'showPanne']);
}, [new AuthMiddleware()]);

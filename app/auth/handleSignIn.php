<?php
require_once __DIR__ . '/../../src/services/AuthService.php';
require_once __DIR__ . '/../../src/services/ResponseService.php';
require_once __DIR__ . '/../../src/services/Logger.php';

$responseServ = new ResponseService();
$authService = new AuthService();
$logger = new Logger();

// Autoriser uniquement POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $responseServ->setMessage("Method not allowed");
  $responseServ->sendResponse(405, true, "/sign-in");
}

// Vérifier présence des champs
if (empty($_POST['email']) || empty($_POST['password'])) {
  $responseServ->setMessage("No info provided");
  $responseServ->sendResponse(400, true, "/sign-in");
}

$email = $_POST['email'];
$password = $_POST['password'];
$remember_me = isset($_POST['rememberme']) ? true : false;

// Essayer de connecter l'utilisateur
$result = $authService->login($email, $password, $remember_me);

if (!$result) {
  $responseServ->setMessage("Email ou mot de passe incorrect");
  $responseServ->sendResponse(401, true, "/sign-in");
}

// Connexion réussie
$logger->info("Le user (ID : {$result['user_id']}) s'est connecté.");
$responseServ->setMessage("Connexion réussie");
$responseServ->sendResponse(200, false, "/");

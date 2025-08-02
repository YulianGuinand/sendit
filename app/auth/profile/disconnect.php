<?php
require_once __DIR__ . '/../../../src/services/AuthService.php';
require_once __DIR__ . '/../../../src/services/ResponseService.php';
require_once __DIR__ . '/../../../src/services/Logger.php';

$responseServ = new ResponseService();
$auth = new AuthService();
$logger = new Logger();

if (!$auth->autoLoginFromCookie()) {
  $responseServ->setMessage("Vous devez être connecté pour être deconnecté.");
  $responseServ->sendResponse(405, true, "/sign-in");
}

$user_id = $auth->getAuthenticatedUserId();

$auth->logout();

if ($user_id) {
  $logger->info("User (ID : $user_id) s'est déconnecté.");
}

$responseServ->setMessage("Vous avez été déconnecté avec succès");
$responseServ->sendResponse(200, false, "/sign-in");

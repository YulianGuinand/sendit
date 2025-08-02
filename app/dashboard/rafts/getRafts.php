<?php
require_once __DIR__ . '/../../../src/services/ResponseService.php';
require_once __DIR__ . '/../../../src/services/RaftsServices.php';
require_once __DIR__ . '/../../../src/services/AuthService.php';

$responseServ = new ResponseService();
$auth = new AuthService();

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
  $responseServ->setMessage("Method not allowed");
  $responseServ->sendResponse(500, true, "/");
}

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

if (!$auth->autoLoginFromCookie()) {
  $responseServ->setMessage("Vous devez être connecté pour accéder à cette page");
  $responseServ->sendResponse(405, true, "/sign-in");
}

$user_id = (int) $auth->getAuthenticatedUserId();
$rafts = RaftsServices::getRaftsByUserId($user_id);

$_SESSION["rafts"] = $rafts;
header("location: /dashboard/rafts");

<?php
require_once __DIR__ . '/../../../src/services/ResponseService.php';
require_once __DIR__ . '/../../../src/services/RaftsServices.php';
require_once __DIR__ . '/../../../src/services/Logger.php';
require_once __DIR__ . '/../../../src/services/AuthService.php';

$responseServ = new ResponseService();
$auth = new AuthService();
$logger = new Logger();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $responseServ->setMessage("Méthode non autorisée.");
  $responseServ->sendResponse(405, true, "/app/dashboard/rafts/getRafts.php");
}

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

if (!$auth->autoLoginFromCookie()) {
  $responseServ->setMessage("Vous devez être connecté pour faire cette action.");
  $responseServ->sendResponse(405, true, "/sign-in");
}

if (!isset($_POST['raft_id'], $_POST['passwordRaft'])) {
  $responseServ->setMessage("Informations manquantes.");
  $responseServ->sendResponse(400, true, "/app/dashboard/rafts/getRafts.php");
}

$raft_id = (int) $_POST['raft_id'];
$user_id = (int) $auth->getAuthenticatedUserId();
$newPassword = (int) $_POST['passwordRaft'];

if (strlen($newPassword) < 8) {
  $responseServ->setMessage("Le mot de passe doit faire minimum 8 caractères.");
  $responseServ->sendResponse(400, true, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);
}

if (!RaftsServices::updatePasswordHash($raft_id, password_hash($newPassword, PASSWORD_DEFAULT), $user_id)) {
  $responseServ->setMessage("Une erreur est survenue. Veuillez réessayer.");
  $responseServ->sendResponse(500, true, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);
}

$logger->info("Le mot de passe du raft (ID : $raft_id) par user (ID : $user_id) a été mis à jour.");

$responseServ->setMessage("Le mot de passe à été mis à jour avec succès !");
$responseServ->sendResponse(200, false, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);

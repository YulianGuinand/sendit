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

if (!isset($_POST['raft_id'])) {
  $responseServ->setMessage("Informations manquantes.");
  $responseServ->sendResponse(400, true, "/app/dashboard/rafts/getRafts.php");
}

$raft_id = (int) $_POST['raft_id'];
$user_id = (int) $auth->getAuthenticatedUserId();
$raft = RaftsServices::getRaftsById($raft_id);

if (!$raft) {
  $responseServ->setMessage("Aucun raft trouvé.");
  $responseServ->sendResponse(404, true, "/app/dashboard/rafts/getRafts.php");
}

$oldToken = $raft->getToken();
$newToken = RaftsServices::GenerateToken();

if (!RaftsServices::updateToken($raft_id, $newToken, $user_id)) {
  $responseServ->setMessage("Erreur lors de la mise à jour du token.");
  $responseServ->sendResponse(500, true, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);
}

$uploadsDir = __DIR__ . '/../../../uploads/';
$oldFolder = $uploadsDir . $oldToken;
$newFolder = $uploadsDir . $newToken;
$oldZip = $oldFolder . '/' . $oldToken . '.zip';
$newZip = $newFolder . '/' . $newToken . '.zip';

if (!is_dir($oldFolder)) {
  $responseServ->setMessage("Dossier introuvable pour l'ancien token.");
  $responseServ->sendResponse(404, true, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);
}

// Renomme le dossier
if (!rename($oldFolder, $newFolder)) {
  $responseServ->setMessage("Erreur lors du renommage du dossier.");
  $responseServ->sendResponse(500, true, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);
}

if (!file_exists($newFolder . '/' . $oldToken . '.zip')) {
  $responseServ->setMessage("Raft introuvable pour l'ancien lien.");
  $responseServ->sendResponse(404, true, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);
}

// Renomme le fichier zip
if (!rename($newFolder . '/' . $oldToken . '.zip', $newZip)) {
  $responseServ->setMessage("Erreur lors du renommage du fichier.");
  $responseServ->sendResponse(500, true, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);
}

$logger->info("Le token du raft (ID : $raft_id) par user (ID : $user_id) a été modifié.");

$responseServ->setMessage("Token mis à jour et fichiers renommés avec succès.");
$responseServ->sendResponse(200, false, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);

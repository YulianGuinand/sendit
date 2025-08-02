<?php
require_once __DIR__ . '/../../../src/services/ResponseService.php';
require_once __DIR__ . '/../../../src/services/RaftsServices.php';
require_once __DIR__ . '/../../../src/services/Logger.php';
require_once __DIR__ . '/../../../src/services/AuthService.php';

$responseServ = new ResponseService();
$logger = new Logger();
$auth = new AuthService();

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


if (!isset($_POST['raft_id'], $_POST['deleteConfirm'], $_POST['raft_token'])) {
  $responseServ->setMessage("Informations manquantes.");
  $responseServ->sendResponse(400, true, "/app/dashboard/rafts/getRafts.php");
}

$raft_id = (int) $_POST['raft_id'];
$user_id = (int) $auth->getAuthenticatedUserId();
$deleteConfirm = $_POST['deleteConfirm'];
$raft_token = $_POST['raft_token'];

if ($deleteConfirm !== 'supprimer') {
  $responseServ->setMessage('Vous devez confirmer la suppression en écrivant "supprimer".');
  $responseServ->sendResponse(400, true, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);
}

if (!preg_match('/^[a-f0-9]{8}-[a-f0-9]{8}-[a-f0-9]{8}-[a-f0-9]{8}$/i', $raft_token)) {
  $this->responseServ->setMessage("Token non valide");
  $this->responseServ->sendResponse(400, true, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);
}

if (!RaftsServices::deleteRaft($raft_id, $user_id)) {
  $responseServ->setMessage("Erreur lors de la suppression du raft.");
  $responseServ->sendResponse(500, true, "/app/dashboard/rafts/show-raft.php?raft_id=" . $raft_id);
}

$uploadDir = __DIR__ . '/../../../uploads/' . $raft_token;

if (is_dir($uploadDir)) {
  $it = new RecursiveDirectoryIterator($uploadDir, RecursiveDirectoryIterator::SKIP_DOTS);
  $files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);

  foreach ($files as $file) {
    if ($file->isDir()) {
      rmdir($file->getRealPath());
    } else {
      unlink($file->getRealPath());
    }
  }

  rmdir($uploadDir);
}

$logger->info("Le raft (ID : $raft_id) a été supprimer par user (ID : $user_id).");

$responseServ->setMessage("Raft supprimé avec succès.");
$responseServ->sendResponse(200, true, "/app/dashboard/rafts/getRafts.php");

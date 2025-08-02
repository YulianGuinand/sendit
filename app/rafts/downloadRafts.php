<?php
require_once __DIR__ . '/../../src/repository/FilesRepository.php';
require_once __DIR__ . '/../../src/services/RaftsServices.php';
require_once __DIR__ . '/../../src/services/ResponseService.php';

$responseServ = new ResponseService();
$raftService = new RaftsServices();

// 1. Vérifie méthode GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  $responseServ->setMessage("Méthode non autorisée.");
  $responseServ->sendResponse(405, true, "/");
}

// 2. Récupération du token depuis la requête
if (!$token || !preg_match('/^[a-zA-Z0-9_-]+$/', $token)) {
  $responseServ->setMessage("Token invalide ou manquant.");
  $responseServ->sendResponse(400, true, "/");
}

// 3. Traitement du token
$raftService->HandleDownload($token);
$pwd = $raftService->getPassword();

// 4. Activation session + stockage du token
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
$_SESSION["token"] = $token;

// 5. Redirection vers le formulaire de mot de passe si besoin
if ($pwd !== null) {
  $responseServ->sendResponse(200, false, "/app/rafts/passwordFile.php");
}

// 6. Récupération des fichiers du raft
$raftId = $raftService->getRaftId();
$filesRepo = new FilesRepository();

try {
  $files = $filesRepo->getFilesByRaftId($raftId);
} catch (\Throwable $th) {
  $responseServ->setMessage("Erreur lors de la récupération des fichiers : " . $th->getMessage());
  $responseServ->sendResponse(500, true, "/");
}

// 7. Aucun fichier
if (empty($files)) {
  $responseServ->setMessage("Aucun fichier trouvé.");
  $responseServ->sendResponse(200, false, "/");
}

// 8. Succès
$_SESSION["files"] = $files;
$responseServ->sendResponse(200, false, "/download");

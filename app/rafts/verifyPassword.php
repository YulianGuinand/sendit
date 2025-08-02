<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../../src/services/ResponseService.php';
require_once __DIR__ . '/../../src/services/RaftsServices.php';
require_once __DIR__ . '/../../src/repository/FilesRepository.php';

$responseServ = new ResponseService();

// 1. Méthode POST obligatoire
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $responseServ->setMessage("Méthode non autorisée.");
    $responseServ->sendResponse(405, true, "/");
}

// 2. Vérification du mot de passe
$password = $_POST['password'] ?? '';
if (empty($password) || strlen($password) <= 1) {
    $responseServ->setMessage("Le mot de passe est requis.");
    $responseServ->sendResponse(400, true, "/");
}

if (strpos($password, " ") !== false) {
    $responseServ->setMessage("Le mot de passe ne doit pas contenir d'espaces.");
    $responseServ->sendResponse(400, true, "/");
}

// 3. Vérification du token de session
$token = $_SESSION["token"] ?? null;
if (!$token) {
    $responseServ->setMessage("Aucun token fourni.");
    $responseServ->sendResponse(400, true, "/");
}

// 4. Récupération du raft
$raftService = new RaftsServices();
$raftService->HandleDownload($token);
$hpassword = $raftService->getPassword();

if ($hpassword === null) {
    $responseServ->setMessage("Accès non autorisé ou raft introuvable.");
    $responseServ->sendResponse(403, true, "/");
}

// 5. Vérification du mot de passe
if (!password_verify($password, $hpassword)) {
    $responseServ->setMessage("Mot de passe incorrect.");
    $responseServ->sendResponse(403, true, "/download/" . $token);
}

// 6. Récupération des fichiers
$raftId = $raftService->getRaftId();
$filesRepo = new FilesRepository();

try {
    $files = $filesRepo->getFilesByRaftId($raftId);
} catch (\Throwable $th) {
    $responseServ->setMessage("Une erreur est survenue : " . $th->getMessage());
    $responseServ->sendResponse(500, true, "/");
}

// 7. Aucun fichier trouvé
if (empty($files)) {
    $responseServ->setMessage("Aucun fichier trouvé pour ce raft.");
    $responseServ->sendResponse(200, false, "/");
}

// 8. Succès : stocke les fichiers en session et redirige
$_SESSION["files"] = $files;
$responseServ->sendResponse(200, false, "/download");

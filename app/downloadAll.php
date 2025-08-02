<?php

include_once __DIR__ . "/../src/services/ResponseService.php";
include_once __DIR__ . "/../src/services/RaftsServices.php";
require_once __DIR__ . '/../src/services/Logger.php';

$responseServ = new ResponseService();
$logger = new Logger();

ob_clean();
ini_set('output_buffering', 'off');
header_remove('Content-Encoding');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $responseServ->setMessage("Méthode non autorisée.");
  $responseServ->sendResponse(405, true, "/");
}

$token = basename($_POST['token'] ?? '');

if (!$token || !preg_match('/^[a-zA-Z0-9_-]+$/', $token)) {
  $responseServ->setMessage("Token invalide ou manquant.");
  $responseServ->sendResponse(400, true, '/');
}

$uploadDir = realpath(__DIR__ . '/../uploads/' . $token);
$filePath = $uploadDir . DIRECTORY_SEPARATOR . $token . '.zip';
$realFilePath = realpath($filePath);

if (!$uploadDir || !$realFilePath || !str_starts_with($realFilePath, $uploadDir) || !file_exists($realFilePath)) {
  $responseServ->setMessage("Fichier introuvable ou invalide.");
  $responseServ->sendResponse(404, true, '/');
}

if (!RaftsServices::incrementRaftDownloadCount($token)) {
  $responseServ->setMessage("Erreur lors de l'enregistrement du téléchargement.");
  $responseServ->sendResponse(500, true, '/');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

$logger->info("Le raft (TOKEN : $token) a été téléchargé" . ($_SESSION["user_id"] ? " par USER (ID : " . $_SESSION["user_id"] . ")" : null));

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="telechargement_' . $token . '.zip"');
header('Content-Length: ' . filesize($realFilePath));
readfile($realFilePath);
exit;

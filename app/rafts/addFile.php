<?php

require_once __DIR__ . '/../../src/domain/model/Raft.php';
require_once __DIR__ . '/../../src/repository/RaftRepository.php';
require_once __DIR__ . '/../../src/services/RaftsServices.php';
require_once __DIR__ . '/../../src/services/FilesServices.php';
require_once __DIR__ . '/../../src/services/ResponseService.php';
require_once __DIR__ . '/../../src/services/Logger.php';

$responseServ = new ResponseService();
$logger = new Logger();

// 1. Autoriser uniquement POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $responseServ->setMessage("Méthode non autorisée.");
  $responseServ->sendResponse(405, true);
}

// 2. Vérifier la présence des infos obligatoires
if (empty($_FILES['files']) || empty($_POST['nbDownloadMax']) || empty($_POST['nbDaysMax'])) {
  $responseServ->setMessage("Informations incomplètes pour le téléversement.");
  $responseServ->sendResponse(400, true);
}

$relativesPaths = json_decode($_POST["relativePath"]);
$token = RaftsServices::GenerateToken();
$filesServ = new FilesServices($_FILES['files'], $relativesPaths, $token);


try {
  $params = $filesServ->paramRafts();
} catch (Exception $e) {
  $responseServ->setMessage("Erreur : " . $e->getMessage());
  $responseServ->sendResponse($e->getCode() ?: 500, true, "/");
}

$maxSize = isset($_SESSION['user_id']) ? 10 * 1024 * 1024 * 1024 : 5 * 1024 * 1024 * 1024; // 10Go ou 5Go
$totalSize = 0;
$files = $params["files"];

foreach ($files as $file) {
  $totalSize += $file->getSize();
  if ($totalSize > $maxSize) {
    $responseServ->setMessage("Taille totale dépassée. Limite : " . ($maxSize / (1024 * 1024 * 1024)) . " Go.");
    $responseServ->sendResponse(413, true, "/");
  }
}

$uploadTmpDir = __DIR__ . '/../../uploads/tmp/';
$zipStoragePath = $filesServ->pathFolder() . $token . '.zip';

// 3. Créer l'archive ZIP
$zip = new ZipArchive();
if ($zip->open($zipStoragePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
  $responseServ->setMessage("Échec lors de la création de l'archive ZIP.");
  $responseServ->sendResponse(500, true);
}

$allowedTypes = [
  // Images
  'image/jpeg',
  'image/png',
  'image/gif',
  'image/webp',
  'image/bmp',
  'image/svg+xml',

  // Documents
  'application/pdf',
  'application/msword',
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
  'application/vnd.ms-excel',
  'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
  'application/vnd.ms-powerpoint',
  'application/vnd.openxmlformats-officedocument.presentationml.presentation', // .pptx
  'text/plain',
  'text/csv',
  'application/rtf',

  // Archives
  'application/zip',
  'application/x-rar-compressed',
  'application/x-7z-compressed',
  'application/x-tar',
  'application/gzip',

  // Audio
  'audio/mpeg',
  'audio/ogg',
  'audio/wav',
  'audio/webm',
  'audio/x-wav',

  // Vidéo
  'video/mp4',
  'video/webm',
  'video/ogg',
  'video/x-msvideo',
];
$allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'docx', 'xlsx', 'pptx', 'zip', 'rar', '7z', 'txt', 'csv'];

$validFileCount = 0;
$tmpFiles = [];

// 4. Ajout des fichiers à l'archive
foreach ($files as $file) {

  if ($file->getError() !== UPLOAD_ERR_OK) {
    $responseServ->setMessage("Erreur lors du téléchargement d’un fichier.");
    $responseServ->sendResponse(400, true);
  }

  if (!in_array($file->getMimetype(), $allowedTypes)) {
    if ($file->getMimetype() !== 'application/octet-stream' && !in_array($extension, $allowedExtensions)) {
      $responseServ->setMessage("Type de fichier non autorisé.");
      $responseServ->sendResponse(422, true);
    }
  }

  $tmpFilePath = $uploadTmpDir . basename($file->getTmpName());

  if (!move_uploaded_file($file->getTmpName(), $tmpFilePath)) {
    $responseServ->setMessage("Échec du déplacement temporaire du fichier.");
    $responseServ->sendResponse(422, true);
  }

  $resolvedTmpFilePath = realpath($tmpFilePath);
  if (!$resolvedTmpFilePath) {
    $responseServ->setMessage("Chemin du fichier temporaire non résolu.");
    $responseServ->sendResponse(500, true);
  }

  $relativePath = $file->getRelativePath() ?: basename($file->getUploadPath());

  if (!$zip->addFile($resolvedTmpFilePath, $relativePath)) {
    $responseServ->setMessage("Échec lors de l’ajout d’un fichier à l’archive.");
    $responseServ->sendResponse(500, true);
  }

  $tmpFiles[] = $tmpFilePath;
  $validFileCount++;
}

$zip->close();

// 5. Nettoyage des fichiers temporaires
foreach ($tmpFiles as $tmpFilePath) {
  unlink($tmpFilePath);
}

// 6. Aucun fichier valide
if ($validFileCount === 0) {
  $responseServ->setMessage("Aucun fichier valide à inclure.");
  $responseServ->sendResponse(422, true);
}

// 7. Démarrage session si besoin
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

// 8. Création de l'objet Raft
$rft = new Raft(
  $token,
  $params["storagePath"],
  $params["createdat"],
  $params["expiresat"],
  0,
  $_SESSION['user_id'] ?? null,
  $_POST['nbDownloadMax']
);

// Ajout du mot de passe si fourni
$pwd = strlen($params["password"]) > 0 ? $params["password"] : null;
$rft->createPassword($pwd);

// 9. Insertion en base
$rftRepo = new RaftRepository();
$raft_id = $rftRepo->insert($rft);
$rftRepo->insertFiles($files, $raft_id);

// 10. Succès — session et redirection
$_SESSION["token"] = $token;
$_SESSION["expiresAt"] = $params["expiresat"];
$_SESSION["nbDownloadMax"] = $rft->getMaxDownloads();

$logger->info("Un raft (ID : $raft_id) a été créé " . ($_SESSION['user_id'] ? 'par USER ID : ' . $_SESSION['user_id'] : null) . "");

$responseServ->setMessage("Téléversement réussi !");
$responseServ->sendResponse(303, false, "/upload-success");

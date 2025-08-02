<?php
require_once __DIR__ . '/../../../src/services/ResponseService.php';
require_once __DIR__ . '/../../../src/services/UsersServices.php';
require_once __DIR__ . '/../../../src/services/Logger.php';
require_once __DIR__ . '/../../../src/services/AuthService.php';

session_start();

$responseServ = new ResponseService();
$userServ = new UsersServices();
$auth = new AuthService();
$logger = new Logger();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $responseServ->setMessage("Méthode non autorisée.");
  $responseServ->sendResponse(405, true, "/profile");
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $responseServ->setMessage("Adresse email invalide.");
  $responseServ->sendResponse(400, true, "/profile");
}

if (!$auth->autoLoginFromCookie()) {
  $responseServ->setMessage("Utilisateur non connecté.");
  $responseServ->sendResponse(401, true, "/sign-in");
}

$user_id = $auth->getAuthenticatedUserId();

try {
  $user = $userServ->getUserById($user_id);
  if (!$user) {
    $responseServ->setMessage("Utilisateur introuvable.");
    $responseServ->sendResponse(404, true, "/profile");
  }

  $user->setEmail($email);

  $usEmail = $userServ->getUserByEmail($email);

  if ($usEmail) {
    $responseServ->setMessage("Cet email est déjà utilisé");
    $responseServ->sendResponse(500, true, "/profile");
  }

  if (!$userServ->updateUser($user)) {
    $responseServ->setMessage("Une erreur est survenue.");
    $responseServ->sendResponse(500, true, "/profile");
  }

  $logger->info("User (ID : $user_id) a modifié son adresse mail.");

  $responseServ->setMessage("Email mis à jour avec succès !");
  $responseServ->sendResponse(200, false, "/profile");
} catch (Exception $e) {
  $responseServ->setMessage("Une erreur est survenue : " . $e->getMessage());
  $responseServ->sendResponse(500, true, "/profile");
}

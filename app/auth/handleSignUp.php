<?php
require_once __DIR__ . '/../../src/services/ResponseService.php';
require_once __DIR__ . '/../../src/services/UsersServices.php';
require_once __DIR__ . '/../../src/services/Logger.php';

$responseServ = new ResponseService();
$userServ = new UsersServices();
$logger = new Logger();

// Autoriser uniquement POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $responseServ->setMessage("Method not allowed");
  $responseServ->sendResponse(405, true, "/sign-up");
}

// Verifier présence des infos obligatoires
if (empty($_POST['email']) || empty($_POST['password']) || empty($_POST['confirm_password'])) {
  $responseServ->setMessage("No info provided");
  $responseServ->sendResponse(400, true, "/sign-up");
}

$email = $_POST['email'];
$password = $_POST['password'];
$confirmPassword = $_POST['confirm_password'];

if (strlen($password) < 8 && strlen($password) > 0) {
  $responseServ->setMessage("Le mot de passe doit minimum contenir 8 caractères.");
  $responseServ->sendResponse(400, true, "/sign-up");
}

// Vérifier si les mots de passe correspondent
if ($password !== $confirmPassword) {
  $responseServ->setMessage("Les mots de passe ne correspondent pas");
  $responseServ->sendResponse(400, true, "/sign-up");
}

// Vérifier si l'utilisateur existe déjà
if ($userServ->getUserByEmail($email) !== null) {
  $responseServ->setMessage("Cet email est déjà utilisé");
  $responseServ->sendResponse(409, true, "/sign-up");
}

// Créer un nouvel utilisateur
$user = new User("", $email, password_hash($password, PASSWORD_DEFAULT), NULL, "USER", new DateTime(), null);
$user_id = $userServ->createUser($user);

if ($user_id) {
  $logger->info("Création du compte (ID : $user_id) reussite.");
  $responseServ->setMessage("Création de l'utilisateur réussie");
  $responseServ->sendResponse(201, false, "/sign-in");
} else {
  $responseServ->setMessage("Erreur lors de la création de l'utilisateur");
  $responseServ->sendResponse(500, true, "/sign-up");
}

<?php
require_once __DIR__ . '/../../../src/services/ResponseService.php';
require_once __DIR__ . '/../../../src/services/UsersServices.php';
require_once __DIR__ . '/../../../src/services/AuthService.php';
require_once __DIR__ . '/../../../src/domain/model/User.php';

$responseServ = new ResponseService();
$userServ = new UsersServices();
$auth = new AuthService();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  $responseServ->setMessage("Method not allowed");
  $responseServ->sendResponse(405, true, "/");
}

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

if (!$auth->autoLoginFromCookie()) {
  $responseServ->setMessage("Vous devez être connecté pour voir votre profil");
  $responseServ->sendResponse(405, true, "/sign-in");
}

$user_id = $auth->getAuthenticatedUserId();

$user = $userServ->getUserById($user_id);

if (!$user) {
  $responseServ->setMessage("Utilisateur non trouvé");
  $responseServ->sendResponse(404, true, "/sign-in");
}

include_once 'components/ConnectedHeader.php';
?>

<div class="toast-container" data-position="top-right">
  <?php

  if (!empty($_SESSION['errors'])) {
    foreach ($_SESSION['errors'] as $error): ?>
      <div class="toast danger show">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
        </svg>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endforeach;
    unset($_SESSION['errors']);
  }

  if (!empty($_SESSION["success"])) {
    foreach ($_SESSION['success'] as $success): ?>
      <div class="toast success show">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <?= htmlspecialchars($success) ?>
      </div>
  <?php endforeach;
    unset($_SESSION['success']);
  }
  ?>
</div>

<main
  class="bg-gradient-to-b from-blue-500 to-blue-700 w-screen h-screen flex items-center justify-center relative">
  <div class="bg-white rounded-md p-4 md:p-6 size-full md:max-w-lg md:h-fit flex justify-center flex-col space-y-2">
    <h1 class="text-2xl font-bold ">Détails du profile</h1>
    <p class="text-sm text-gray-600">Ici, vous pouvez modifier les informations de votre compte.</p>
    <form action="app/auth/profile/update-profile.php" method="POST" class="space-y-2">
      <label for="email" class="font-semibold">Votre Email</label>
      <div class="flex flex-row gap-2">
        <input id="email" type="email" name="email" value="<?= htmlspecialchars($user->getEmail()) ?>" class="flex-1 py-3 px-4 border rounded-md">
        <button class="p-3 border rounded-md hover:bg-gray-50 transition-colors">
          Mettre à jour
        </button>
      </div>
    </form>

    <div class="w-full flex justify-start">
      <a href="/app/auth/profile/disconnect.php" class="w-fit bg-red-700 px-4 py-2 rounded-md text-white cursor-pointer hover:bg-red-600 text-center mt-2">Se déconnecter</a>
    </div>
  </div>
</main>

<script type="module" src="assets/js/main.js"></script>
<?php
include_once 'components/Footer.php';

<?php
require_once __DIR__ . '/../../src/services/ResponseService.php';
$responseServ = new ResponseService();

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
  $responseServ->setMessage("Method not allowed");
  $responseServ->sendResponse(405, true);
}

if (isset($_SESSION['user_id'])) {
  include_once 'components/ConnectedHeader.php';
} else {
  include_once 'components/Header.php';
}
?>
<div class="toast-container" data-position="top-right">
  <?php
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }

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
<main class="relative w-screen h-screen flex items-center justify-center bg-gradient-to-b from-blue-500 to-blue-700">
  <div class="bg-white rounded-md p-4 size-full md:size-fit flex items-center justify-center">
    <form action="verifyPassword.php"
      method="post" class="flex flex-col gap-7">
      <h2 class="text-blue-600 font-medium text-xl flex justify-center ">
        Veuillez renseigner votre mot de passe

      </h2>
      <input name="password"
        id="password"
        type="password"
        placeholder="Password"
        class="border border-[#1d4ed8] rounded-md py-4 px-4">
      <button type="submit"
        class="bg-blue-700 px-4 rounded-md text-white cursor-pointer h-12 hover:bg-blue-600">Soumettre</button>
    </form>
  </div>
</main>

<script type="module" src="../../assets/js/main.js"></script>

<?php

require_once "components/Footer.php";

<?php
include_once 'components/Header.php';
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
<main
  class="bg-gradient-to-b from-blue-500 to-blue-700 w-screen h-screen flex items-center justify-center relative">

  <div class="w-full max-w-md shadow-md bg-white rounded-md p-4">
    <h1 class="text-2xl font-bold">
      S&apos;inscrire
    </h1>
    <p class="mb-4 text-sm text-gray-500">
      Veuillez saisir votre adresse électronique, votre mot de passe et confirmer votre mot de passe pour vous inscrire.
    </p>
    <form method="POST" action="app/auth/handleSignUp.php">
      <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" id="email" required
          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
      </div>
      <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700">
          Mot de passe
        </label>
        <input type="password" name="password" id="password" required
          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
      </div>
      <div class="mb-4">
        <label for="confirm_password" class="block text-sm font-medium text-gray-700">
          Confirmer le mot de passe
        </label>
        <input type="password" name="confirm_password" id="confirm_password" required
          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
      </div>
      <button type="submit"
        class="w-full bg-blue-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200">
        S&apos;inscrire</button>
  </div>

</main>

<script type="module" src="assets/js/main.js"></script>
<?php
include_once 'components/Footer.php';

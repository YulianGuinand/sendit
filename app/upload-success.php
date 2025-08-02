<?php
require_once __DIR__ . '/../src/services/ResponseService.php';
$responseServ = new ResponseService();

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

if (isset($_SESSION['user_id'])) {
  include_once 'components/ConnectedHeader.php';
} else {
  include_once 'components/Header.php';
}

$token = $_SESSION["token"];
$nbDownloadMax = $_SESSION["nbDownloadMax"];
$expiresAt = $_SESSION["expiresAt"];

unset($_SESSION["token"]);
unset($_SESSION["nbDownloadMax"]);
unset($_SESSION["expiresAt"]);

if ($token === null || $nbDownloadMax === null || $expiresAt === null) {
  $responseServ->setMessage("Manque d'information");
  $responseServ->sendResponse(405, true);
}

$formatter = new IntlDateFormatter(
  'fr_FR',
  IntlDateFormatter::LONG,
  IntlDateFormatter::NONE
);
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

<main class="w-screen h-screen flex items-center justify-center bg-gradient-to-b from-blue-500 to-blue-700">
  <div class="w-full h-fit flex flex-col justify-center md:max-w-md bg-white md:rounded-md p-4 space-y-4">
    <div>
      <h1 class="font-medium text-lg">Téléversement Réussi</h1>
      <h3 class="text-gray-500 text-sm">Vous pouvez dès maintenant partager ce lien pour transférer vos fichiers.</h3>
    </div>

    <div class="flex flex-row items-center h-8">
      <input value="http://localhost/download/<?= $token ?>" disabled class="rounded-l-lg w-full border border-gray-300 px-2 py-1 h-full text-gray-400" />
      <button id="copyBtn" class="h-full w-10 bg-blue-600 rounded-r-lg flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-copy-icon lucide-copy size-4 text-white">
          <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
          <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
        </svg>
      </button>
    </div>

    <table class="w-full">
      <tbody class="w-full flex flex-col gap-2">
        <tr class="w-full flex justify-between">
          <td>
            <p class="text-left w-full">Date d&apos;expiration : </p>
          </td>
          <td class="text-right">
            <span class="font-medium text-right"><?= ucfirst($formatter->format($expiresAt)) ?></span>
          </td>
        </tr>
        <tr class="w-full flex justify-between items-center">
          <td>
            <p class="text-left w-full flex justify-between">Nombre de téléchargement maximum : </p>
          </td>
          <td class="text-right">
            <span class="font-medium"><?= $nbDownloadMax ?></span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</main>

<script>
  const textToCopy = "http://localhost/download/<?= $token ?>";
  const btn = document.getElementById("copyBtn");

  btn.addEventListener("click", () => {
    navigator.clipboard.writeText(textToCopy)
      .then(() => {
        btn.disabled = true;
        btn.style.backgroundColor = "#60a5fa"
        btn.innerHTML = `
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-check-icon lucide-check-check size-4 text-white">
      <path d="M18 6 7 17l-5-5" />
      <path d="m22 10-7.5 7.5L13 16" />
    </svg>
    `

        setTimeout(() => {
          btn.disabled = false;
          btn.style.backgroundColor = "#2563eb"
          btn.innerHTML = `
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-copy-icon lucide-copy size-4 text-white">
        <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
      </svg>
      `
        }, 3000)
      })
  })
</script>

<?php include_once 'components/Footer.php'; ?>
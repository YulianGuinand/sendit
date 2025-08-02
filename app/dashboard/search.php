<?php
require_once __DIR__ . '/../../src/services/ResponseService.php';
require_once __DIR__ . '/../../src/services/RaftsServices.php';
require_once __DIR__ . '/../../src/services/FilesServices.php';
require_once __DIR__ . '/../../src/services/AuthService.php';

$responseServ = new ResponseService();
$auth = new AuthService();

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
  $responseServ->setMessage("Method not allowed");
  $responseServ->sendResponse(500, true, "/");
}

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

if (!isset($_GET['value'])) {
  $responseServ->setMessage("No info provided.");
  $responseServ->sendResponse(500, true, "/");
}

if (!$auth->autoLoginFromCookie()) {
  $responseServ->setMessage("Vous devez être connecté pour accéder à cette page");
  $responseServ->sendResponse(405, true, "/sign-in");
}

$user_id = $auth->getAuthenticatedUserId();
$value = $_GET['value'];

$results = FilesServices::searchByFilename($value, $user_id);

include_once __DIR__ . '/../../components/DashboardHeader.php'; ?>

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

<main class="w-full min-h-screen">
  <section class="py-8 px-8 sm:px-16 space-y-14">
    <div class="w-full flex flex-col sm:flex-row justify-between">
      <h1 class="text-2xl font-semibold">Résultats de recherche</h1>

      <div class="flex flex-row items-center text-gray-500 text-sm gap-2">
        <a href="/dashboard" class="hover:text-blue-500">Aperçu</a>
      </div>
    </div>

    <h3 class="text-xl font-semibold">
      Raft contenant les fichiers recherchés.
    </h3>
    <div class="flex flex-col justify-center sm:justify-start sm:flex-row flex-wrap gap-2">
      <?php foreach ($results as $raft) : ?>
        <div class="w-full max-w-3xl bg-white p-4 border rounded-lg space-y-8">
          <a href="/app/dashboard/rafts/show-raft.php?raft_id=<?= $raft['raid'] ?>" class="text-sm w-fit py-2 px-4 bg-blue-500 hover:bg-blue-600 transition rounded-md text-white">
            Voir le raft
          </a>
          <div class="space-y-4 overflow-x-scroll">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 rounded-md overflow-hidden mt-2">
              <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                  <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Nom du fichier</th>
                  <th scope="col" class="px-4 py-2 text-right text-sm font-medium text-gray-700 dark:text-gray-300">Taille (octets)</th>
                  <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Type MIME</th>
                  <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Chemin relatif</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
                <?php foreach ($raft['files'] as $file): ?>
                  <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    <td class="px-4 py-2 text-sm text-gray-900 dark:text-gray-100">
                      <?php
                      $filename = htmlspecialchars($file['fifilename']);
                      echo mb_strlen($filename) > 50 ? mb_substr($filename, 0, 47) . '...' : $filename;
                      ?>
                    </td>
                    <td class="px-4 py-2 text-xs sm:text-sm text-right text-gray-900 dark:text-gray-400"><?= number_format($file['fisize']) ?></td>
                    <td class="px-4 py-2 text-xs sm:text-sm text-gray-900 dark:text-gray-400"><?= htmlspecialchars($file['fimimetype']) ?></td>
                    <td class="px-4 py-2 text-xs sm:text-sm text-gray-900 dark:text-gray-400"><?= strlen(htmlspecialchars($file['firelativepath'])) > 0 ? htmlspecialchars($file['firelativepath']) : "Le fichier est dans le dossier source" ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endforeach ?>
    </div>
  </section>
</main>

<?php
include_once __DIR__ . '/../../components/DashboardFooter.php';

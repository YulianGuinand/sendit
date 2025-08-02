<?php
require_once __DIR__ . '/../../../src/domain/model/Raft.php';
require_once __DIR__ . '/../../../src/services/ResponseService.php';
require_once __DIR__ . '/../../../src/services/AuthService.php';

$responseServ = new ResponseService();
$auth = new AuthService();

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
  $responseServ->setMessage("Method not allowed");
  $responseServ->sendResponse(500, true, "/");
}

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

if (!$auth->autoLoginFromCookie()) {
  $responseServ->setMessage("Vous devez être connecté pour accéder à cette page");
  $responseServ->sendResponse(405, true, "/sign-in");
}

$rafts = $_SESSION["rafts"] ?: [];

$formatter = new IntlDateFormatter(
  'fr_FR',
  IntlDateFormatter::LONG,
  IntlDateFormatter::NONE,
  'Europe/Berlin',
  IntlDateFormatter::GREGORIAN,
  'd MMM yyyy'
);

$now = new DateTime('now', new DateTimeZone('Europe/Berlin'));

include_once __DIR__ . '/../../../components/DashboardHeader.php';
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

<main class="w-full min-h-screen">
  <section class="py-8 px-16 space-y-4">
    <div class="w-full flex flex-row justify-between">
      <h1 class="text-2xl font-semibold">Tous vos Rafts</h1>

      <div class="flex flex-row items-center text-gray-500 text-sm gap-2">
        <a href="/dashboard" class="hover:text-blue-500">Aperçu</a>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 translate-y-0.5">
          <path d="m9 18 6-6-6-6" />
        </svg>
        <a href="/dashboard/rafts" class="hover:text-blue-500">Rafts</a>
      </div>
    </div>
    <div class="w-full bg-white p-4 border rounded-lg space-y-4 overflow-x-scroll">
      <h1 class="text-xl font-semibold">Rafts</h1>
      <div class="w-full h-[1px] bg-gray-100"></div>
      <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 rounded-md overflow-hidden">
        <thead class="bg-gray-50 dark:bg-gray-800">
          <tr>
            <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">
              Date de téléversement
            </th>
            <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">
              Date d&apos;expiration
            </th>
            <th scope="col" class="px-6 py-3 text-center text-sm font-medium text-gray-700 dark:text-gray-300">
              Statut
            </th>
            <th scope="col" class="px-6 py-3 text-right text-sm font-medium text-gray-700 dark:text-gray-300">
              Nombre de téléchargement
            </th>
            <th scope="col" class="px-6 py-3 text-right text-sm font-medium text-gray-700 dark:text-gray-300">
              Nombre de téléchargement maximum
            </th>
            <th scope="col" class="px-6 py-3 text-right text-sm font-medium text-gray-700 dark:text-gray-300">
              Actions
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
          <?php if (count($rafts) === 0) : ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
              <td colspan="6" class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 text-center">Vous n&apos;avez pas de rafts</td>
            </tr>
          <?php else : ?>
            <?php foreach ($rafts as $rft) : ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                  <?= $formatter->format($rft->getCreatedAt()) ?>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-400">
                  <?= $formatter->format($rft->getExpiresAt()) ?>
                </td>
                <?php $isExpired = $rft->getExpiresAt() < $now ?>
                <td class="px-6 py-3 text-sm text-center <?= $isExpired ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' ?>">
                  <p class="<?= $isExpired ? 'bg-red-50' : 'bg-green-50' ?> rounded-full py-1"><?= $isExpired ? "Expiré" : "Actif" ?></p>
                </td>
                <td class="px-6 py-4 text-sm text-right text-gray-900 dark:text-gray-400">
                  <?= $rft->getNbDownloads() ?>
                </td>
                <td class="px-6 py-4 text-sm text-right text-gray-900 dark:text-gray-400">
                  <?= $rft->getMaxDownloads() ?>
                </td>
                <td class="px-6 py-4 text-right text-sm">
                  <form method="get" class="w-full" action="../app/dashboard/rafts/show-raft.php">
                    <input type="hidden" name="raft_id" value="<?= $rft->getRaftId() ?>" class="hidden">
                    <button type="submit" class="text-blue-600 dark:text-blue-400">Voir</button>
                  </form>
                </td>
              </tr>
            <?php endforeach ?>
          <?php endif ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<script type="module" src="../../../assets/js/main.js"></script>

<?php
include_once __DIR__ . '/../../../components/DashboardFooter.php';

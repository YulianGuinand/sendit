<?php
require_once __DIR__ . '/../../src/services/ResponseService.php';
require_once __DIR__ . '/../../src/services/RaftsServices.php';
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

if (!$auth->autoLoginFromCookie()) {
  $responseServ->setMessage("Vous devez être connecté pour accéder à cette page");
  $responseServ->sendResponse(405, true, "/sign-in");
}

$user_id = $auth->getAuthenticatedUserId();

$raftServ = new RaftsServices();

$activeRafts = $raftServ->getActiveRaftsByUserId($user_id);
$expiresSoon = $raftServ->getRaftsExpiringSoonByUserId($user_id);
$nbDownloads = $raftServ->getDownloadsThisMonth($user_id);
$recentRafts = $raftServ->getRaftsFromLastWeekByUserId($user_id);
$raftsNoPwd = $raftServ->getRaftIdsAndLinksWithoutPasswordByUserId($user_id);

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
  <section class="py-8 px-8 sm:px-16 space-y-4">
    <div class="w-full flex flex-col sm:flex-row justify-between">
      <h1 class="text-2xl font-semibold">Aperçu</h1>

      <div class="flex flex-row items-center text-gray-500 text-sm gap-2">
        <a href="/dashboard" class="hover:text-blue-500">Aperçu</a>
      </div>
    </div>

    <!-- Alertes -->
    <?php if (count($raftsNoPwd) > 0 || count($expiresSoon) > 0) : ?>
      <p class="text-sm text-gray-500">
        Liste rapide des éléments qui nécessitent une attention :
      </p>
      <div class="flex flex-col md:flex-row gap-2">
        <?php if (count($raftsNoPwd) > 0) : ?>
          <div class="w-full md:max-w-3xl bg-red-50 border border-red-200 rounded-lg p-4 space-y-4 overflow-x-scroll">
            <h2 class="text-sm text-red-500 font-semibold">Rafts sans mot de passe</h2>
            <table class="min-w-full divide-y divide-red-200 bg-red-50 rounded-md overflow-hidden mt-4">
              <thead class="bg-red-100 ">
                <tr>
                  <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-red-700 border-r border-red-200">Lien de téléchargement</th>
                  <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-red-700 ">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-red-100 ">
                <?php if (count($raftsNoPwd) === 0): ?>
                  <tr class="bg-red-100/60 hover:bg-red-100/80 transition">
                    <td colspan="2" class="px-6 py-4 text-sm text-gray-900  text-center">Aucun raft sans mot de passe trouvé</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($raftsNoPwd as $raft): ?>
                    <tr class="bg-red-100/60 hover:bg-red-100/80 transition">
                      <td class="px-6 py-4 text-sm text-red-500 border-r border-red-200">
                        <input type="text" disabled value="<?= 'http://localhost/download/' . $raft['link'] ?>" class="w-full bg-transparent text-red-600 text-sm">
                      </td>
                      <td class="px-6 py-4 text-sm text-red-600 ">
                        <a href="/app/dashboard/rafts/show-raft.php?raft_id=<?= $raft['id'] ?>" class="underline hover:text-red-800">Voir</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        <?php endif ?>
        <?php if (count($expiresSoon) > 0) : ?>
          <div class="w-full md:max-w-3xl bg-red-50 border border-red-200 rounded-lg p-4 space-y-4 overflow-x-scroll">
            <h2 class="text-sm text-red-500 font-semibold">Rafts expirant dans les 3 prochains jours</h2>
            <table class="min-w-full divide-y divide-red-200 bg-red-50 rounded-md overflow-hidden mt-4">
              <thead class="bg-red-100 ">
                <tr>
                  <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-red-700 border-r border-red-200">Lien de téléchargement</th>
                  <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-red-700 ">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-red-100 ">
                <?php if (count($expiresSoon) === 0): ?>
                  <tr class="bg-red-100/60 hover:bg-red-100/80 transition">
                    <td colspan="2" class="px-6 py-4 text-sm text-gray-900  text-center">Aucun raft sans mot de passe trouvé</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($expiresSoon as $raft): ?>
                    <tr class="bg-red-100/60 hover:bg-red-100/80 transition">
                      <td class="px-6 py-4 text-sm text-red-500 border-r border-red-200">
                        <input type="text" disabled value="<?= 'http://localhost/download/' . $raft->getToken() ?>" class="w-full bg-transparent text-red-600 text-sm">
                      </td>
                      <td class="px-6 py-4 text-sm text-red-600 ">
                        <a href="/app/dashboard/rafts/show-raft.php?raft_id=<?= $raft->getRaftId() ?>" class="underline hover:text-red-800">Voir</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        <?php endif ?>
      </div>
    <?php endif ?>

    <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <!-- Transferts en cours -->
      <div class="w-full bg-white p-4 border rounded-lg space-y-4 overflow-x-scroll">
        <h3 class="text-xl font-semibold">
          Transferts en cours
        </h3>
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 rounded-md overflow-hidden mt-8">
          <thead class="bg-gray-50 dark:bg-gray-800">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Lien de téléchargement</th>
              <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
            <?php if (count($activeRafts) === 0): ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                <td colspan="6" class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 text-center">Aucun transferts en cours</td>
              </tr>
            <?php else: ?>
              <?php foreach ($activeRafts as $raft): ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                    <input type="text" disabled value="<?= 'http://localhost/download/' . $raft->getToken() ?>" class="w-full">
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-400">
                    <a href="/app/dashboard/rafts/show-raft.php?raft_id=<?= $raft->getRaftId() ?>" class="underline">Voir</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Expirations à venir -->
      <div class="w-full bg-white p-4 border rounded-lg space-y-4 overflow-x-scroll">
        <h3 class="text-xl font-semibold">
          Expirations à venir
        </h3>

        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 rounded-md overflow-hidden mt-8">
          <thead class="bg-gray-50 dark:bg-gray-800">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Lien de téléchargement</th>
              <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
            <?php if (count($expiresSoon) === 0): ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                <td colspan="6" class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 text-center">Aucun raft proche de l&apos;expiration</td>
              </tr>
            <?php else: ?>
              <?php foreach ($expiresSoon as $raft): ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                    <input type="text" disabled value="<?= 'http://localhost/download/' . $raft->getToken() ?>" class="w-full">
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-400">
                    <a href="/app/dashboard/rafts/show-raft.php?raft_id=<?= $raft->getRaftId() ?>" class="underline">Voir</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Téléchargements ce mois-ci -->
      <div class="w-full bg-white p-4 border rounded-lg space-y-4">
        <h3 class="text-xl font-semibold">
          Téléchargements ce mois-ci
        </h3>

        <p class="text-gray-500 text-sm">Vous avez ce mois ci <span class="font-semibold"><?= $nbDownloads ?></span> téléchargement<?= $nbDownloads > 1 ? "s" : "" ?> de vos rafts.</p>
      </div>

    </div>


    <!-- Derniers transferts -->
    <div class="w-full flex flex-col sm:flex-row justify-between">
      <h2 class="text-2xl font-semibold">Derniers transferts</h2>
    </div>

    <div class="w-full max-w-xl bg-white p-4 border rounded-lg space-y-8">
      <div class="space-y-4 overflow-x-scroll">
        <h3 class="text-xl font-semibold">
          Raft de la semaine
        </h3>

        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 rounded-md overflow-hidden mt-8">
          <thead class="bg-gray-50 dark:bg-gray-800">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Lien de téléchargement</th>
              <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
            <?php if (count($recentRafts) === 0): ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                <td colspan="6" class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 text-center">Aucun transferts récents</td>
              </tr>
            <?php else: ?>
              <?php foreach ($recentRafts as $raft): ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                    <input type="text" disabled value="<?= 'http://localhost/download/' . $raft->getToken() ?>" class="w-full">
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-400">
                    <a href="/app/dashboard/rafts/show-raft.php?raft_id=<?= $raft->getRaftId() ?>" class="underline">Voir</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <a href="/app/dashboard/rafts/getRafts.php" class="block w-fit mt-16 py-2 px-4 bg-blue-500 hover:bg-blue-600 text-white rounded-md transition text-center">Voir tous les transferts</a>
    </div>


  </section>
</main>

<script type="module" src="../../assets/js/main.js"></script>
<?php
include_once __DIR__ . '/../../components/DashboardFooter.php';

<?php
require_once __DIR__ . '/../../../src/services/ResponseService.php';
require_once __DIR__ . '/../../../src/services/RaftsServices.php';
require_once __DIR__ . '/../../../src/domain/model/Raft.php';
require_once __DIR__ . '/../../../src/repository/FilesRepository.php';
require_once __DIR__ . '/../../../src/services/AuthService.php';

$responseServ = new ResponseService();
$auth = new AuthService();

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
  $responseServ->setMessage("Method not allowed");
  $responseServ->sendResponse(500, true, "/");
}

if (!$auth->autoLoginFromCookie()) {
  $responseServ->setMessage("Vous devez être connecté pour accéder à cette page");
  $responseServ->sendResponse(405, true, "/sign-in");
}

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

if (!isset($_GET['raft_id'])) {
  $responseServ->setMessage("Method not allowed");
  $responseServ->sendResponse(500, true, "/dashboard/rafts");
}

$raft_id = $_GET['raft_id'];

$raft = RaftsServices::getRaftsById($raft_id);

if (!$raft) {
  $responseServ->setMessage("Aucun raft trouvé");
  $responseServ->sendResponse(404, true, "/dashboard/rafts");
}

$fileServ = new FilesRepository();

$files = $fileServ->getFilesByRaftId($raft_id);

$formatter = new IntlDateFormatter(
  'fr_FR',
  IntlDateFormatter::LONG,
  IntlDateFormatter::NONE,
  'Europe/Berlin',
  IntlDateFormatter::GREGORIAN,
  'd MMM yyyy'
);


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

<main class="w-full">
  <section class="py-8 px-8 sm:px-16 space-y-4">
    <div class="w-full flex flex-col sm:flex-row justify-between">
      <h1 class="text-2xl font-semibold">Information pour chaque Raft</h1>

      <div class="flex flex-row items-center text-gray-500 text-sm gap-2">
        <a href="/dashboard" class="hover:text-blue-500">Aperçu</a>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 translate-y-0.5">
          <path d="m9 18 6-6-6-6" />
        </svg>
        <a href="/dashboard/rafts" class="hover:text-blue-500">Rafts</a>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 translate-y-0.5">
          <path d="m9 18 6-6-6-6" />
        </svg>
        <a href="#" class="hover:text-blue-500">Raft</a>
      </div>
    </div>
    <!-- FICHIERS -->
    <div class="w-full bg-white p-4 border rounded-lg space-y-4 overflow-x-scroll">
      <h2 class="text-xl font-semibold">
        Fichers
      </h2>

      <?php if (count($files) === 0): ?>
        <p>Aucun fichier trouvé.</p>
      <?php else: ?>
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 rounded-md overflow-hidden mt-8">
          <thead class="bg-gray-50 dark:bg-gray-800">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Nom du fichier</th>
              <th scope="col" class="px-6 py-3 text-right text-sm font-medium text-gray-700 dark:text-gray-300">Taille (octets)</th>
              <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Type MIME</th>
              <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Chemin relatif</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
            <?php if (count($files) === 0): ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                <td colspan="6" class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 text-center">Aucun fichier trouvé</td>
              </tr>
            <?php else: ?>
              <?php foreach ($files as $file): ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                    <?php
                    $filename = htmlspecialchars($file['fifilename']);
                    echo mb_strlen($filename) > 50 ? mb_substr($filename, 0, 47) . '...' : $filename;
                    ?>
                  </td>
                  <td class="px-6 py-4 text-sm text-right text-gray-900 dark:text-gray-400"><?= number_format($file['fisize']) ?></td>
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-400"><?= htmlspecialchars($file['fimimetype']) ?></td>
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-400"><?= strlen(htmlspecialchars($file['firelativepath'])) > 0 ? htmlspecialchars($file['firelativepath']) : "Le fichier est dans le dossier source" ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
    <!-- ACTIONS -->
    <div class="w-full flex flex-col sm:flex-row justify-between">
      <h2 class="text-2xl font-semibold">Actions</h2>
    </div>

    <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <!-- Expiration date -->
      <div class="w-full bg-white p-4 border rounded-lg space-y-4">
        <h3 class="text-xl font-semibold">
          Date d&apos;expiration
        </h3>

        <div class="space-y-8">
          <p class="text-sm text-gray-600">Ce raft expirera le : <span class="font-semibold"><?= $formatter->format($raft->getExpiresAt()) ?></span></p>

          <form action="update-expiration.php" method="POST" class="space-y-2">
            <div class="flex flex-col 2xl:flex-row items-center justify-between gap-2">
              <input type="hidden" name="raft_id" value="<?= $raft_id ?>">
              <select id="expirationSelector" name="expirationDays" class="rounded border p-2 flex-1 w-full">
                <option value="7">7 jours</option>
                <option value="14">14 jours</option>
                <option value="21">21 jours</option>
                <option value="28">28 jours</option>
              </select>
              <button type="submit" class="w-full 2xl:w-min 2xl:whitespace-nowrap bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition-colors">
                Modifier délai d&apos;expiration
              </button>
            </div>
            <div class="w-full flex flex-col sm:flex-row justify-between text-xs">
              <p id="expirationPrevision" class="text-gray-600"></p>
              <p id="expirationWarning" class="text-red-400">Le raft expire aujourd'hui ou a déjà expiré !</p>
            </div>
          </form>
        </div>
      </div>

      <!-- Max download -->
      <div class="w-full bg-white p-4 border rounded-lg space-y-4">
        <h3 class="text-xl font-semibold">
          Nombre de téléchargements maximum
        </h3>

        <div class="space-y-8">
          <p class="text-sm text-gray-600">Le nombre de téléchargements maximum est de : <span class="font-semibold"><?= $raft->getMaxDownloads() ?></span></p>

          <form action="update-maxdownload.php" method="POST" class="space-y-2">
            <div class="flex flex-col 2xl:flex-row items-center justify-between gap-2">
              <input type="hidden" name="raft_id" value="<?= $raft_id ?>">
              <select id="maxSelector" name="maxDownload" class="rounded border p-2 flex-1 w-full">
                <option value="5" <?= $raft->getMaxDownloads() == '5' ? 'selected' : '' ?>>5</option>
                <option value="50" <?= $raft->getMaxDownloads() == '50' ? 'selected' : '' ?>>50</option>
                <option value="100" <?= $raft->getMaxDownloads() == '100' ? 'selected' : '' ?>>100</option>
                <option value="150" <?= $raft->getMaxDownloads() == '150' ? 'selected' : '' ?>>150</option>
              </select>
              <button type="submit" class="w-full 2xl:w-min 2xl:whitespace-nowrap bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition-colors">
                Modifier le nombre maximum
              </button>
            </div>
            <div class="w-full flex flex-col sm:flex-row justify-between text-xs">
              <p id="maxWarning" class="text-red-400">Le nombre de téléchargements a déjà dépassé ce nombre !</p>
            </div>
          </form>
        </div>
      </div>

      <!-- Password -->
      <div class="w-full bg-white p-4 border rounded-lg space-y-4">
        <label for="passwordRaft">
          <h3 class="text-xl font-semibold">
            Mot de passe
          </h3>
        </label>

        <div class="space-y-8">
          <p class="text-sm text-gray-600">
            <?= $raft->getHashedPassword() ? "Un mot de passe a déja été défini pour protéger ce raft" :
              "Aucun mot de passe n'a été défini pour protéger ce raft"  ?>
          </p>

          <form action="update-password.php" method="POST" class="space-y-2">
            <div class="flex flex-col 2xl:flex-row items-center justify-between gap-2">
              <input type="hidden" name="raft_id" value="<?= $raft_id ?>">
              <input id="passwordRaft" type="password" name="passwordRaft" placeholder="Mot de passe" class="rounded border p-2 flex-1 w-full text-sm text-gray-600" />
              <button type="submit" class="w-full 2xl:w-min 2xl:whitespace-nowrap bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition-colors">
                Créer un nouveau mot de passe
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Token -->
      <div class="w-full bg-white p-4 border rounded-lg space-y-4">
        <h3 class="text-xl font-semibold">
          Lien de partage
        </h3>

        <div class="space-y-8">
          <p class="text-sm text-gray-600">
            Ce lien permet de partager le raft à d&apos;autres personnes.
          </p>

          <form action="update-token.php" method="POST" class="space-y-2">
            <div class="flex flex-col 2xl:flex-row items-center justify-between gap-2">
              <input type="hidden" name="raft_id" value="<?= $raft_id ?>">
              <input type="text" disabled value="http://localhost/download/<?= $raft->getToken() ?>" class="rounded border p-2 flex-1 w-full text-sm text-gray-400" />
              <button type="submit" class="w-full 2xl:w-min 2xl:whitespace-nowrap bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition-colors flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                  <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                  <path d="M3 3v5h5" />
                  <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                  <path d="M16 16h5v5" />
                </svg>
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>

    <!-- SUPRESSION -->
    <div class="w-full flex flex-col sm:flex-row justify-between">
      <label for="deleteConfirm">
        <h2 class="text-2xl font-semibold">Supprimer</h2>
      </label>
    </div>

    <div class="w-full md:max-w-3xl bg-red-50 border border-red-200 rounded-lg p-4 space-y-4">
      <p class="text-sm text-red-400">
        Cette action est définitive. Écrivez "<span class="font-semibold underline">supprimer</span>" pour confirmer la suppression du raft et de tous ses fichiers.
      </p>

      <form action="delete-raft.php" method="POST" class="flex flex-col md:flex-row gap-2">
        <input type="hidden" name="raft_token" value="<?= $raft->getToken() ?>">
        <input type="hidden" name="raft_id" value="<?= $raft_id ?>">
        <input type="text" id="deleteConfirm" name="deleteConfirm" placeholder="supprimer" class="w-full md:max-w-md border border-red-200 rounded-md py-2 px-4 text-red-500 placeholder-red-400 focus:outline-none focus:ring-0  focus:border-red-500">

        <button type="submit" class="bg-red-400 text-white py-2 px-6 rounded-md hover:bg-red-500">
          Supprimer
        </button>
      </form>
    </div>

  </section>
</main>

<script>
  const prev = document.getElementById("expirationPrevision");
  const sel = document.getElementById("expirationSelector");
  const warning = document.getElementById("expirationWarning");
  const createdAt = <?= $raft->getCreatedAt()->getTimestamp() ?>;

  function updateExpirationDate() {
    const days = parseInt(sel.value);
    const expirationDate = new Date((createdAt + (days * 24 * 60 * 60)) * 1000);

    prev.textContent = `Le raft expirera le ${expirationDate.toLocaleDateString('fr-FR', {
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    })}`;

    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const expiration = new Date(expirationDate);
    expiration.setHours(0, 0, 0, 0);

    if (expiration <= today) {
      warning.style.display = 'block';
    } else {
      warning.style.display = 'none';
    }
  }

  sel.addEventListener('change', updateExpirationDate);
  updateExpirationDate();
</script>

<script>
  const maxWarning = document.getElementById("maxWarning");
  const maxSel = document.getElementById("maxSelector");
  const maxDownload = <?= $raft->getNbDownloads() ?>;

  function updateMaxDownload() {
    const max = parseInt(maxSel.value);

    if (max <= maxDownload) {
      maxWarning.style.display = 'block';
    } else {
      maxWarning.style.display = 'none';
    }
  }

  maxSel.addEventListener('change', updateMaxDownload);
  updateMaxDownload();
</script>

<script type="module" src="../../../assets/js/main.js"></script>

<?php

include_once __DIR__ . '/../../../components/DashboardFooter.php';

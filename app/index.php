<?php
include_once __DIR__ . "/../src/services/AuthService.php";

$auth = new AuthService();

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if (!$auth->autoLoginFromCookie()) {
  include_once 'components/Header.php';
} else {
  include_once 'components/ConnectedHeader.php';
}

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
  <!-- FORM -->
  <div class="bg-white rounded-md p-4 size-full md:size-fit flex items-center justify-center flex-col">
    <form id="form" method="POST" action="app/rafts/addFile.php" enctype="multipart/form-data">
      <div
        class="flex flex-col size-full gap-2 md:gap-0 md:flex-row md:h-[300px] md:max-h-[500px] justify-center">
        <div
          class="md:w-fit md:min-h-[300px] max-h-[200px] h-full md:max-h-[500px] relative flex flex-col items-start justify-center">
          <input hidden class="hidden" type="text" name="relativePath" id="relativePath" />
          <!-- CHAMP INPUT -->
          <input
            type="file"
            name="files"
            id="file-input"
            class="hidden"
            multiple />

          <!-- ZONE POUR MONTRER LES FICHIERS -->
          <div
            class="w-full hidden md:h-[300px] overflow-y-scroll border-b border-gray-200 no-scrollbar"
            id="file-display-area"></div>

          <!-- SVG -->
          <div
            id="svg"
            class="min-h-[300px] flex flex-col items-center justify-center gap-6">
            <label for="file-input" class="rounded-2xl">
              <div
                class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center shadow-md cursor-pointer">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  class="size-6">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
              </div>
            </label>
            <div class="flex flex-col items-center">
              <p class="text-center font-medium">
                Cliquez pour ajouter vos fichiers.
              </p>
              <label for="folderInput" class="text-xs text-center w-fit">Ou
                <span
                  class="font-semibold hover:underline z-10 relative cursor-pointer">ajouter un dossier</span></label>
              <input
                type="file"
                name="folderInput"
                id="folderInput"
                class="hidden"
                webkitdirectory
                directory
                multiple
                hidden />
              <div id="filteredInputs"></div>
            </div>
          </div>

          <!-- BOUTONS POUR AJOUTER APRES -->
          <div
            id="afterButtons"
            class="hidden flex-row gap-2 mt-3 mr-4 items-center">
            <label for="file-input" class="cursor-pointer">
              <div
                class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center shadow-md"
                id="addFileBtn">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  class="size-6">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
              </div>
            </label>
            <div class="flex flex-col">
              <label
                for="file-input"
                class="font-medium text-sm cursor-pointer">Ajouter des fichiers</label>
              <label for="folderInput" class="text-xs">Ou
                <span
                  class="font-semibold hover:underline z-10 relative cursor-pointer">ajouter un dossier</span></label>
            </div>
          </div>
        </div>
        <div
          id="line"
          class="hidden h-[1px] min-w-[300px] max-w-[500px] md:w-[1px] md:min-h-[300px] md:max-h-[500px] md:min-w-0 md:max-w-[1px] bg-blue-950"></div>
        <div
          id="settingsBox"
          class="w-[300px] h-[300px] hidden flex-col">
          <h2 class="text-blue-600 font-medium text-xl ml-4">Paramètres</h2>

          <!-- PARAMETRES -->
          <div class="flex-1 flex flex-col ml-4 gap-2 max-h-[270px] overflow-y-scroll hideScrollBar">
            <!-- MOT DE PASSE -->
            <div>
              <label for="isSelected" class="text-sm">Activer mot de passe :</label>
              <input type="checkbox" class="activePasswordBtn" id="isSelected">
              <div class="inputPassword hidden">
                <label for="passwordInput" class="font-normal text-sm">Votre mot de passe :</label>
                <div class="flex flex-row w-full relative group">
                  <input placeholder="Mot de passe" id="passwordInput" type="password" class="flex-1 border-b border-l border-t border-blue-700 rounded-tl-lg rounded-bl-lg pl-2 text-gray-700 " name="password">
                  <button id="copyBtn" type="button" class="bg-blue-700 size-fit p-2 rounded-r-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-white">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- TELECHARGEMENT -->
            <div class="flex flex-col gap-2">
              <label for="nbDownloadMax" class="font-normal text-sm">Nombre de téléchargement maximum :</label>
              <select name="nbDownloadMax" id="nbDownloadMax" class="text-gray-900 text-sm rounded-lg block w-full py-2.5 pl-1 border border-blue-700 cursor-pointer">
                <option value="5">5</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option selected value="150">150</option>
              </select>
            </div>

            <!-- DATE -->
            <div class="flex flex-col gap-2 mb-4">
              <label for="nbDaysMax" class="font-normal text-sm">Expiration dans :</label>
              <select name="nbDaysMax" id="nbDaysMax" class="text-gray-900 text-sm rounded-lg block w-full py-2.5 pl-1 border border-blue-700 cursor-pointer">
                <option selected value="7">7 jours</option>
                <option value="14">14 jours</option>
                <option value="21">21 jours</option>
                <option value="28">28 jours</option>
              </select>
            </div>
          </div>

          <button
            type="submit"
            class="bg-blue-700 ml-4 w-[95%] py-2 px-4 rounded-md hover:bg-blue-700/90 text-white cursor-pointer">
            Envoyer
          </button>
        </div>
      </div>
    </form>

    <div class="w-full flex justify-center mt-4">
      <a
        href="/"
        class="text-xs text-gray-600 underline hover:text-gray-800 font-medium">Conditions D'utilisation</a>
    </div>
  </div>
</main>

<script type="module" src="assets/js/main.js"></script>

<?php include_once 'components/Footer.php';
exit();
?>
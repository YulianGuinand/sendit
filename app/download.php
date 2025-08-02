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

$files = $_SESSION["files"];

if (!$files) {
  $responseServ->setMessage("Pas de fichiers");
  $responseServ->sendResponse(405, true, "/");
}

$json = json_encode([
  'files' => $files,
]);
?>

<div class="bg-gradient-to-b from-blue-500 to-blue-700 w-screen h-screen flex items-center justify-center relative">
  <div class="bg-white rounded-md p-4 w-full sm:max-w-md h-fit sm:max-h-fit space-y-2 flex items-center justify-center flex-col">
    <div class="w-full">
      <h1 class="text-gray-900 font-semibold">
        Télécharger
      </h1>
    </div>

    <div class="text-sm w-full h-full max-h-96 sm:h-56 flex flex-col sm:flex-row gap-2 sm:gap-1">
      <div class="w-full sm:w-1/2 max-h-full overflow-y-scroll rounded-sm no-scrollbar">
        <button id="backBtn" class="back-button bg-blue-200 hidden">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0" />
          </svg>
        </button>
        <ul id="fileList"></ul>
      </div>

      <div class="w-full sm:w-1/2 h-full rounded-sm flex items-end">
        <form method="post" action="/app/downloadAll.php" class="w-full">
          <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION["token"]); ?>">
          <input type="hidden" name="files" value="<?= base64_encode(serialize($files)); ?>">
          <button class="w-full p-2 border-none bg-blue-800 text-white rounded-md hover:bg-blue-700 transition-colors">Télécharger</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php

?>

<script>
  const {
    files
  } = <?= $json ?>;

  function formatBytes(bytes) {
    const sizes = ['octets', 'Ko', 'Mo', 'Go', 'To'];
    if (bytes === 0) return '0 octets';
    const i = Math.floor(Math.log(bytes) / Math.log(1024));
    const value = bytes / Math.pow(1024, i);
    return value.toFixed(1).replace('.', ',') + ' ' + sizes[i];
  }

  function getFolderSize(files, folderPath) {
    let total = 0;

    files.forEach(file => {
      if (file.firelativepath.startsWith(folderPath)) {
        total += file.fisize;
      }
    });

    return total;
  }



  const root = {
    name: "/",
    dirs: {},
    files: []
  };

  files.forEach(file => {
    const parts = file.firelativepath.split('/');
    let current = root;

    for (let i = 0; i < parts.length; i++) {
      const part = parts[i];
      const isFile = i === parts.length - 1;

      if (isFile) {
        current.files.push(file);
      } else {
        if (!current.dirs[part]) {
          current.dirs[part] = {
            name: part,
            dirs: {},
            files: []
          };
        }
        current = current.dirs[part];
      }
    }
  });
  const backBtn = document.getElementById('backBtn');
  const fileList = document.getElementById('fileList');

  let currentPath = [];
  let currentNode = root;

  function render() {
    fileList.innerHTML = '';

    for (const dirName in currentNode.dirs) {
      const li = document.createElement('li');
      li.className = "file clickable-folder";

      const folderPath = [...currentPath, dirName].join('/') + '/';

      const folderSize = getFolderSize(files, folderPath);


      li.innerHTML = `
      <div class="file-info-container">
        <div class="file-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
          </svg>
        </div>
        <p class="file-info">
          ${dirName.length > 15 ? dirName.substring(0, 15) + "..." : dirName}
          <span class="file-size">
            (${formatBytes(folderSize)})
          </span>
        </p>
      </div>
      `;
      li.style.cursor = 'pointer';
      li.onclick = () => {
        currentPath.push(dirName);
        currentNode = currentNode.dirs[dirName];
        render();
      };
      fileList.appendChild(li);
    }

    currentNode.files.forEach(file => {
      const li = document.createElement('li');
      li.className = "file";

      li.innerHTML = `
      <div class="file-info-container">
        <div class="file-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
          </svg>
        </div>
        <p class="file-info">
          ${file.fifilename.length > 15 ? file.fifilename.substring(0, 15) + "..." : file.fifilename}
          <span class="file-size">
            (${formatBytes(file.fisize)})
          </span>
        </p>
      </div>
      `;


      fileList.appendChild(li);
    });

    // Bouton retour
    backBtn.classList.toggle('hidden', currentPath.length === 0);
  }

  backBtn.onclick = () => {
    currentPath.pop();
    currentNode = root;
    currentPath.forEach(part => {
      currentNode = currentNode.dirs[part];
    });
    render();
  };

  render();
</script>
<?php

include_once "components/Footer.php";

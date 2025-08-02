<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SEND-IT</title>
  <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="../styles.css" />
  <link rel="icon" type="image/x-icon" href="assets/icons/favicon.ico">
  <link
    href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css"
    rel="stylesheet" />
</head>

<body class="relative">
  <header class="fixed top-0 left-0 w-screen py-4 bg-white border-b z-50">
    <nav class="container mx-auto flex items-center justify-end">
      <ul>
        <li>
          <a class="bg-blue-500 hover:bg-blue-400 rounded-md py-2 px-4 transition text-white" href="/">Revenir en lien sûr</a>
        </li>
      </ul>
    </nav>
  </header>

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
    <div class="bg-white rounded-md p-4 size-full md:size-fit flex items-center justify-center flex-col">
      <h1 class="text-sm text-gray-600">Oups Erreur 404</h1>

      <p class="capitalize text-xl sm:text-4xl">Page Non Trouvée</p>

      <img class="size-96" src="/assets/404.svg" alt="error 404 img">
    </div>

  </main>
</body>
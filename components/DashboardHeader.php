<?php
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>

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
  <style>
    .toast-container {
      position: fixed;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      z-index: 99;
    }

    .toast {
      box-sizing: border-box;
      padding: 0.75rem;
      background-color: white;
      border-radius: 0.5rem;
      position: relative;
      padding-right: 2.5rem;
      user-select: none;
      transition: transform 300ms ease-in-out;
      display: flex;
      gap: 0.5rem;
      align-items: center;
    }

    .toast.can-close {
      cursor: pointer;
    }

    .toast.can-close:hover {
      color: #991b1b;
    }

    .toast.can-close::after {
      content: "\00D7";
      position: absolute;
      right: 8px;
      top: -5px;
      font-size: 22px;
    }

    .toast.danger,
    .toast.error {
      color: #dc2626;
    }

    .toast.success {
      color: #0bc40b;
    }

    .toast-container[data-position$="-right"] {
      right: 1rem;
      transform: translateX(110%);
    }

    .toast-container[data-position$="-left"] {
      left: 1rem;
    }

    .toast-container[data-position^="top-"] {
      top: 1rem;
    }

    .toast-container[data-position^="bottom-"] {
      bottom: 1rem;
    }

    .toast-container[data-position^="center-"] {
      top: 50%;
      transform: translateY(-50%);
    }

    .toast-container[data-position$="-center"] {
      left: 50%;
      transform: translateX(-50%);
    }

    .toast-container .toast.show {
      transform: translateX(-110%);
    }
  </style>
</head>

<body class="relative bg-gray-50 flex flex-row">
  <nav class="h-screen w-full pt-16 fixed top-0 z-50 max-w-xs bg-white border-r -translate-x-[100%] transition-transform will-change-transform" id="dashboardNav">
    <a href="/" class="w-full border-b flex justify-center">
      <img src="<?= 'assets/img/logo.jpg' ?>" alt="Logo" class="h-16 my-2" />
    </a>
    <ul class="w-full h-fit overflow-y-scroll no-scrollbar px-4 space-y-2">
      <p class="uppercase text-gray-500 text-xs mt-4 mb-4">menu</p>
      <li class="w-full <?= str_contains($url, '/dashboard') && !str_contains($url, '/dashboard/rafts') ? 'bg-blue-50' : '' ?> rounded-lg flex flex-row">
        <a href="/dashboard" class="w-full py-2 px-4 flex flex-row items-center <?= str_contains($url, '/dashboard') && !str_contains($url, '/dashboard/rafts') ? 'text-blue-700' : 'text-neutral-900' ?> ">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5 mr-2">
            <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
            <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
          </svg>
          Aperçu
        </a>
      </li>
      <li class="w-full <?= str_contains($url, '/dashboard/rafts') ? 'bg-blue-50' : '' ?> rounded-lg flex flex-row">
        <a href="/app/dashboard/rafts/getRafts.php" class="w-full py-2 px-4 flex flex-row items-center <?= str_contains($url, '/dashboard/rafts') ? 'text-blue-700' : 'text-neutral-900' ?> ">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5 mr-2">
            <path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z" />
            <path d="M2 10h20" />
          </svg>
          Rafts
        </a>
      </li>
    </ul>
  </nav>
  <div id="content" class="relative block w-full pt-20">
    <nav class="w-full bg-white border-b p-4 flex flex-row gap-4 fixed top-0 left-0 z-50">
      <svg id="closeNav" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-9 p-2 bg-white border rounded-md text-gray-500 cursor-pointer">
        <path d="M15 12H3" />
        <path d="M17 18H3" />
        <path d="M21 6H3" />
      </svg>

      <form action="/app/dashboard/search.php" method="GET" class="py-1.5 px-4 bg-white text-gray-500 border rounded-md text-sm flex flex-row gap-4 items-center hover:outline-1 hover:ring-1 shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
          <path d="m21 21-4.34-4.34" />
          <circle cx="11" cy="11" r="8" />
        </svg>
        <input type="text" name="value" placeholder="Rehercher parmis vos fichiers..." class="outline-none w-full ring-0 focus:ring-0 focus:outline-none sm:min-w-sm">
      </form>
    </nav>
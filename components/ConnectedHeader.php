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

<body class="relative">
  <?php include_once __DIR__ . "/ConnectedNavBar.php" ?>
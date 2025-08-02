<header class="w-full flex justify-center fixed top-0 left-0 z-50 bg-white">
  <nav class="container flex justify-between h-16 items-center mr-4">
    <a href="/">
      <img src="<?= 'assets/img/logo.jpg' ?>" alt="Logo" class="h-10 md:h-12 lg:h-16" />
    </a>
    <!-- Menu burger (mobile) -->
    <button id="openMenuBtn" class="block md:hidden text-3xl">
      <svg
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
        stroke-width="1.5"
        stroke="currentColor"
        class="size-8">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
      </svg>
    </button>
    <!-- BOUTON DESKTOP -->
    <ul class="hidden md:flex flex-row gap-4">
      <li>
        <!-- Faire le lien vers page dashboard -->
        <a
          href="/dashboard"
          class="bg-white px-4 py-2 rounded-md text-black cursor-pointer h-12 hover:bg-gray-100">
          Dashboard</a>
      </li>
      <li>
        <!-- Faire le lien vers page profile -->
        <a
          href="/profile"
          class="bg-blue-700 px-4 py-2 rounded-md text-white cursor-pointer h-12 hover:bg-blue-600">
          Profile</a>
      </li>
    </ul>

    <!-- MENU MOBILE -->
    <ul
      class="flex md:hidden fixed bg-white bottom-0 right-0 top-0 left-0 translate-x-full z-40 items-center justify-center flex-col gap-4 transition-all duration-300 ease-in-out"
      id="menu">
      <button id="closeMenuBtn" class="absolute top-4 right-4">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.5"
          stroke="currentColor"
          class="size-10">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M6 18 18 6M6 6l12 12" />
        </svg>
      </button>
      <div class="flex flex-col items-end">
        <li class="text-right">
          <!-- Faire le lien vers page dashboard -->
          <a
            href="/dashboard"
            class="text-black cursor-pointer text-3xl uppercase flex flex-row items-center">
            Dashboard</a>
        </li>
        <li class="w-fit">
          <!-- Faire le lien vers page profile -->
          <a
            href="/profile"
            class="text-black cursor-pointer text-3xl uppercase flex flex-row items-center">
            Profile</a>
        </li>
      </div>
    </ul>
  </nav>
</header>

<script>
  const openMenuBtn = document.getElementById("openMenuBtn");
  const closeMenuBtn = document.getElementById("closeMenuBtn");
  const menu = document.getElementById("menu");

  openMenuBtn.addEventListener("click", () => {
    menu.style.translate = "0";
  });

  closeMenuBtn.addEventListener("click", () => {
    menu.style.translate = "";
  });
</script>
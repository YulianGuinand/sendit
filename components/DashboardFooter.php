</div>
<script>
  const nav = document.getElementById("dashboardNav");
  const closeBtn = document.getElementById("closeNav");
  let isOpen = false;

  function adapteMenu() {
    switch (isOpen) {
      case true:
        nav.style.transform = "translateX(100%)";
        nav.style.position = "fixed";
        break;
      case false:
        nav.style.position = "";
        nav.style.transform = "translateX(0%)";
        break
    }
    isOpen = !isOpen;
  }

  closeBtn.addEventListener("click", adapteMenu)
  adapteMenu();
</script>
</body>

</html>
import FormManager from "./Form.js";
import Toast from "./Toast.js";

const toasts = document.querySelectorAll(".toast");

if (toasts.length > 0) {
  setTimeout(() => {
    toasts.forEach((toast) => {
      const container = toast.parentElement;
      toast.classList.remove("show");
      toast.addEventListener("transitionend", () => {
        toast.remove();
        if (container.hasChildNodes()) return;
        container.remove();
      });
    });
  }, 5000);
}

const formManager = new FormManager(
  ["#file-input", "#folderInput"],
  "#file-display-area",
  "#svg"
);

const form = document.getElementById("form");
form.addEventListener("submit", (e) => {
  formManager.submit(e);
});

// copy btn
const copyBtn = document.getElementById("copyBtn");

copyBtn.addEventListener("click", () => {
  navigator.clipboard
    .writeText(formManager.passwordInput.value)
    .then(() => {
      new Toast({
        text: "Mot de passe copié !",
        type: "success",
        autoClose: 3000,
      });
    })
    .catch((err) => {
      new Toast({
        text: "Impossible de copier dans le press-papier !",
        type: "error",
        autoClose: 3000,
      });
    });
});

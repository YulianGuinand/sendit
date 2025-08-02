import { getDeleteIcon, getFileIcon, getFolderIcon } from "./Icon.js";
import Toast from "./Toast.js";

export default class FormManager {
  constructor(inputSelectors, displaySelector, svgPlusIcon) {
    this.displayArea = document.querySelector(displaySelector);
    this.svgFolder = document.querySelector(svgPlusIcon);
    this.line = document.getElementById("line");
    this.settingsBox = document.getElementById("settingsBox");
    this.buttonContainer = document.getElementById("afterButtons");
    this.inputRelativePath = document.getElementById("relativePath");

    this.inputs = inputSelectors.map((s) => document.querySelector(s));
    this.filteredInputs = document.getElementById("filteredInputs");
    this.selectedFiles = [];
    this.currentPath = "";

    this.forbiddenExtensions = new Set([
      "exe",
      "bat",
      "sh",
      "cmd",
      "com",
      "msi",
      "js",
      "jsp",
      "php",
      "asp",
      "aspx",
      "jar",
      "war",
      "py",
      "rb",
      "pl",
      "vbs",
      "vb",
      "wsf",
      "ps1",
      "scr",
      "pif",
      "gadget",
      "msc",
      "dll",
      "sys",
      "drv",
      "cpl",
      "lnk",
      "iso",
      "img",
      "bin",
      "cue",
      "apk",
      "deb",
      "rpm",
      "dmg",
      "pkg",
    ]);

    this.setupInputs();
  }

  setupInputs() {
    this.inputs.forEach((input) => {
      input.addEventListener("change", (e) => {
        const newFiles = Array.from(e.target.files || []);
        let relativesPaths = [];
        newFiles.forEach((file) => {
          this.addFile(file);
          relativesPaths.push(file["webkitRelativePath"]);
        });
        this.inputRelativePath.value = JSON.stringify(relativesPaths);
        this.renderFileList();
        input.value = ""; // reset input
      });
    });
  }

  addFile(file) {
    const extension = file.name.split(".").pop().toLowerCase();
    if (this.forbiddenExtensions.has(extension)) {
      return this.toast(
        `Le fichier ${file.name} n'est pas autorisé.`,
        "danger"
      );
    }

    const fullPath = this.buildFilePath(file);
    const alreadyExists = this.selectedFiles.some(
      (f) =>
        (f.webkitRelativePath || f.name) === fullPath && f.size === file.size
    );

    if (alreadyExists) {
      return this.toast(`Le fichier ${file.name} existe déjà.`, "error");
    }

    const wrappedFile = new File([file], file.name, {
      type: file.type,
      lastModified: file.lastModified,
    });

    Object.defineProperty(wrappedFile, "webkitRelativePath", {
      value: fullPath,
    });
    this.selectedFiles.push(wrappedFile);
  }

  buildFilePath(file) {
    return [this.currentPath, file.webkitRelativePath || file.name]
      .filter(Boolean)
      .join("/");
  }

  toast(message, type) {
    new Toast({ text: message, type, autoClose: 3000 });
  }

  removeFile(fileName) {
    this.selectedFiles = this.selectedFiles.filter((f) => f.name !== fileName);
    this.renderFileList();
  }

  renderFileList(path = this.currentPath) {
    this.currentPath = path;
    this.displayArea.innerHTML = "";

    if (this.selectedFiles.length === 0) return this.showEmptyState();

    this.showFileList();
  }

  showEmptyState() {
    this.displayArea.style.display = "none";
    this.svgFolder.style.display = "flex";
    this.line.style.display = "none";
    this.settingsBox.style.display = "none";
    this.buttonContainer.style.display = "none";
  }

  showFileList() {
    this.displayArea.style.display = "block";
    this.svgFolder.style.display = "none";
    this.line.style.display = "block";
    this.settingsBox.style.display = "flex";
    this.buttonContainer.style.display = "flex";

    if (this.currentPath) this.displayArea.appendChild(this.createBackButton());

    const ul = document.createElement("ul");
    ul.className = "list-file";

    const { folders, files } = this.groupFiles();

    folders.forEach((f) => ul.appendChild(this.createFolderItem(f)));
    files.forEach((f) => ul.appendChild(this.createFileItem(f)));

    this.displayArea.appendChild(ul);
  }

  createBackButton() {
    const btn = document.createElement("button");
    btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16">
    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/>
    </svg>`;
    btn.className = "back-button bg-blue-200";
    btn.onclick = () => {
      const parts = this.currentPath.split("/").filter(Boolean);
      parts.pop();
      this.renderFileList(parts.join("/"));
    };
    return btn;
  }

  groupFiles() {
    const folders = {};
    const files = [];

    this.selectedFiles.forEach((file) => {
      const relPath = file.webkitRelativePath || file.name;
      const segments = relPath.split("/").filter(Boolean);
      const base = this.currentPath ? this.currentPath.split("/") : [];

      if (segments.slice(0, base.length).join("/") !== this.currentPath) return;

      const sub = segments.slice(base.length);

      if (sub.length > 1) {
        const folder = sub[0];
        folders[folder] = [...(folders[folder] || []), file];
      } else {
        files.push(file);
      }
    });

    return {
      folders: Object.entries(folders).map(([name, files]) => ({
        name,
        files,
      })),
      files,
    };
  }

  createFolderItem(folder) {
    const li = document.createElement("li");
    li.className = "file clickable-folder";

    const icon = document.createElement("div");
    icon.className = "file-icon";
    icon.innerHTML = getFolderIcon();

    const name = document.createElement("p");
    name.className = "file-info";
    name.textContent = folder.name;
    const size = (
      folder.files.reduce((sum, f) => sum + f.size, 0) / 1024
    ).toFixed(2);
    name.innerHTML += ` <span class="file-size">(${size} KB)</span>`;

    const btn = document.createElement("button");
    btn.className = "file-remove";
    btn.innerHTML = getDeleteIcon();
    btn.onclick = () => {
      const fullPath = [this.currentPath, folder.name]
        .filter(Boolean)
        .join("/");
      this.selectedFiles = this.selectedFiles.filter(
        (f) => !f.webkitRelativePath?.startsWith(fullPath + "/")
      );
      this.renderFileList();
    };

    const container = document.createElement("div");
    container.className = "file-info-container";
    container.append(icon, name);

    li.append(container, btn);
    li.onclick = (e) => {
      if (!e.target.closest(".file-remove")) {
        this.renderFileList(
          [this.currentPath, folder.name].filter(Boolean).join("/")
        );
      }
    };

    return li;
  }

  createFileItem(file) {
    const li = document.createElement("li");
    li.className = "file";

    const icon = document.createElement("div");
    icon.className = "file-icon";
    icon.innerHTML = getFileIcon(file);

    const name = document.createElement("p");
    name.className = "file-info";
    const shortName =
      file.name.length > 20 ? file.name.slice(0, 15) + "…" : file.name;
    name.textContent = shortName;
    name.innerHTML += ` <span class="file-size">(${(file.size / 1024).toFixed(
      2
    )} KB)</span>`;

    const btn = document.createElement("button");
    btn.className = "file-remove";
    btn.innerHTML = getDeleteIcon();
    btn.onclick = () => this.removeFile(file.name);

    const container = document.createElement("div");
    container.className = "file-info-container";
    container.append(icon, name);

    li.append(container, btn);
    return li;
  }

  submit(e) {
    this.filteredInputs.innerHTML = "";

    if (this.selectedFiles.length === 0) {
      e.preventDefault();
      return;
    }

    const dt = new DataTransfer();
    this.selectedFiles.forEach((file) => dt.items.add(file));

    const fileInput = document.createElement("input");
    fileInput.type = "file";
    fileInput.name = "files[]";
    fileInput.multiple = true;
    fileInput.files = dt.files;

    this.filteredInputs.appendChild(fileInput);
  }
}

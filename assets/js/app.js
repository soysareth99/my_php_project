// assets/js/app.js
(() => {
  const app = document.getElementById("app");
  const toggleBtn = document.getElementById("toggleSidebar");

  // ---- Sidebar collapse ----
  if (app && toggleBtn) {
    // restore collapse state
    const saved = localStorage.getItem("sidebar_collapsed");
    if (saved === "1") app.classList.add("collapsed");

    toggleBtn.addEventListener("click", () => {
      app.classList.toggle("collapsed");
      localStorage.setItem("sidebar_collapsed", app.classList.contains("collapsed") ? "1" : "0");
    });
  }

  // ---- Active navlink auto-highlight (optional) ----
  // If you already do active class in PHP, this won't hurt.
  const current = location.pathname.split("/").pop();
  document.querySelectorAll(".sidebar .navlink").forEach((a) => {
    const href = (a.getAttribute("href") || "").split("/").pop();
    if (href && href === current) a.classList.add("active");
  });

  // ---- Tooltip (Bootstrap) ----
  // add attribute: data-bs-toggle="tooltip" title="..."
  if (window.bootstrap) {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
      new bootstrap.Tooltip(el);
    });
  }

  // ---- Simple toast (optional) ----
  // call: showToast("Saved successfully");
  window.showToast = (message = "Done", type = "success") => {
    let holder = document.getElementById("toastHolder");
    if (!holder) {
      holder = document.createElement("div");
      holder.id = "toastHolder";
      holder.className = "toast-holder";
      document.body.appendChild(holder);
    }

    const toast = document.createElement("div");
    toast.className = `mini-toast ${type}`;
    toast.innerHTML = `
      <div class="mini-toast-body">
        <i class="bi ${type === "success" ? "bi-check-circle" : type === "danger" ? "bi-x-circle" : "bi-info-circle"}"></i>
        <span>${message}</span>
      </div>
      <button class="mini-toast-close" type="button">&times;</button>
    `;

    holder.appendChild(toast);

    toast.querySelector(".mini-toast-close").onclick = () => toast.remove();
    setTimeout(() => toast.classList.add("show"), 10);
    setTimeout(() => toast.remove(), 3000);
  };
})();

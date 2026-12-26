(() => {
  const button = document.querySelector(".menu-toggle"),
    nav = document.querySelector(".site-nav"),
    toggle = document.querySelector(".theme-toggle"),
    labels = window.rashidulPortfolioLabels || {};
  button?.addEventListener("click", () => {
    const open = button.getAttribute("aria-expanded") !== "true";
    button.setAttribute("aria-expanded", String(open));
    button.setAttribute(
      "aria-label",
      open ? labels.closeNavigation : labels.openNavigation,
    );
    nav?.classList.toggle("open", open);
  });
  nav?.querySelectorAll("a").forEach((link) =>
    link.addEventListener("click", () => {
      nav.classList.remove("open");
      button?.setAttribute("aria-expanded", "false");
    }),
  );
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      nav?.classList.remove("open");
      button?.setAttribute("aria-expanded", "false");
    }
  });
  const setTheme = (theme) => {
    document.documentElement.dataset.theme = theme;
    toggle?.setAttribute(
      "aria-label",
      theme === "dark" ? labels.switchLight : labels.switchDark,
    );
    if (toggle)
      toggle.querySelector("span").textContent = theme === "dark" ? "☀" : "☾";
    try {
      localStorage.setItem("rashidul-portfolio-theme", theme);
    } catch {}
  };
  setTheme(document.documentElement.dataset.theme || "light");
  toggle?.addEventListener("click", () =>
    setTheme(
      document.documentElement.dataset.theme === "dark" ? "light" : "dark",
    ),
  );
})();

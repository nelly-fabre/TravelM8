(() => {
    const root = document.documentElement;
    const button = document.getElementById("theme-toggle");
    const icon = button?.querySelector(".theme-toggle__icon");
    if (!button) return;

    const apply = (theme) => {
        root.setAttribute("data-theme", theme);
        icon.textContent = theme === "dark" ? "☀" : "☾";
    };

    // Use the saved choice, otherwise keep the system preference
    const saved = localStorage.getItem("theme");
    if (saved) apply(saved);
    else
        icon.textContent =
            root.getAttribute("data-theme") === "dark" ||
            matchMedia("(prefers-color-scheme: dark)").matches
                ? "☀"
                : "☾";

    button.addEventListener("click", () => {
        const current =
            root.getAttribute("data-theme") === "dark" ||
            (!root.getAttribute("data-theme") &&
                matchMedia("(prefers-color-scheme: dark)").matches)
                ? "dark"
                : "light";
        const next = current === "dark" ? "light" : "dark";
        localStorage.setItem("theme", next);
        apply(next);
    });
})();

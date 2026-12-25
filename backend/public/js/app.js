/*
 * What every page needs: the theme switch, the menu of the phone and the panels
 * that close on Escape or on a click beside them. The theme is kept only while
 * it differs from the system, so the page goes on following the system.
 */
(() => {
    const meta = document.querySelector('meta[name="color-scheme"]');
    const system = matchMedia("(prefers-color-scheme: dark)");
    const read = () => {
        try { return localStorage.getItem("color-scheme"); } catch { return null; }
    };
    const apply = () => { meta.content = read() || "light dark"; };

    document.getElementById("theme").addEventListener("click", () => {
        const dark = meta.content === "light dark" ? system.matches : meta.content === "dark";
        const next = dark ? "light" : "dark";
        const same = next === (system.matches ? "dark" : "light");
        try {
            same ? localStorage.removeItem("color-scheme") : localStorage.setItem("color-scheme", next);
        } catch { /* The choice then lasts until the next page. */ }
        meta.content = same ? "light dark" : next;
    });
    addEventListener("storage", (event) => { if (event.key === "color-scheme") apply(); });

    const button = document.getElementById("menu-button");
    const menu = document.getElementById("menu");
    const open = (yes) => {
        menu.classList.toggle("is-open", yes);
        button.setAttribute("aria-expanded", yes);
        document.documentElement.style.overflow = yes ? "hidden" : "";
        for (const part of [document.getElementById("content"), document.querySelector(".foot")]) part.inert = yes;
    };
    button.addEventListener("click", () => open(button.getAttribute("aria-expanded") !== "true"));
    matchMedia("(max-width: 760px)").addEventListener("change", () => open(false));

    addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;
        if (button.getAttribute("aria-expanded") === "true") { open(false); button.focus(); }
        const panel = document.querySelector("details.menu[open]");
        if (panel) { panel.open = false; panel.querySelector("summary").focus(); }
    });
    addEventListener("click", (event) => {
        for (const panel of document.querySelectorAll("details.menu[open]")) {
            if (!panel.contains(event.target) || event.target.closest("a")) panel.open = false;
        }
    });
})();

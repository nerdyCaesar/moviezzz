(() => {
    "use strict";

    // Create the loading screen. Without JavaScript, nothing blocks the page.
    const loader = document.createElement("div");
    loader.className = "page-loader";
    loader.hidden = true;
    loader.setAttribute("role", "status");
    loader.setAttribute("aria-live", "polite");

    loader.innerHTML = `
        <div class="loader-content">
            <span class="loader-spinner" aria-hidden="true"></span>
            <strong>MOVIEZZZ</strong>
            <p>Loading your next scene...</p>
        </div>
    `;

    document.body.appendChild(loader);

    const main = document.querySelector("main");
    const projectPath = new URL(".", window.location.href).pathname;
    let timeout;

    function hideLoader() {
        clearTimeout(timeout);
        loader.hidden = true;
        main?.removeAttribute("aria-busy");
    }

    function showLoader() {
        loader.hidden = false;
        main?.setAttribute("aria-busy", "true");

        // Recover if navigation is cancelled or takes too long.
        clearTimeout(timeout);
        timeout = setTimeout(hideLoader, 8000);
    }

    function isProjectPage(url) {
        return (
            url.origin === window.location.origin &&
            url.pathname.startsWith(projectPath) &&
            url.pathname.endsWith(".php")
        );
    }

    // Show while the current page is still loading.
    if (document.readyState !== "complete") {
        showLoader();
    }

    window.addEventListener("load", hideLoader, { once: true });

    // Prevent a stuck overlay when using browser Back/Forward.
    window.addEventListener("pageshow", hideLoader);

    window.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            hideLoader();
        }
    });

    // Show when navigating to another PHP page in this project.
    document.addEventListener("click", (event) => {
        if (
            event.defaultPrevented ||
            event.button !== 0 ||
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        const link = event.target instanceof Element
            ? event.target.closest("a[href]")
            : null;

        if (
            !link ||
            link.hasAttribute("download") ||
            (link.target && link.target !== "_self")
        ) {
            return;
        }

        const url = new URL(link.href, window.location.href);

        if (!isProjectPage(url)) {
            return;
        }

        // Ignore links within the current page, such as review anchors.
        if (
            url.pathname === window.location.pathname &&
            url.search === window.location.search
        ) {
            return;
        }

        showLoader();
    });

    // Covers login, registration, searches, reviews, and favorites.
    document.addEventListener("submit", (event) => {
        const form = event.target;

        if (
            event.defaultPrevented ||
            !(form instanceof HTMLFormElement) ||
            (form.target && form.target !== "_self") ||
            form.method.toLowerCase() === "dialog"
        ) {
            return;
        }

        const url = new URL(
            form.action || window.location.href,
            window.location.href
        );

        if (isProjectPage(url)) {
            showLoader();
        }
    });
        // Light and dark mode
    const themeButton = document.getElementById("theme-toggle");

    function updateThemeButton() {
        const currentTheme =
            document.documentElement.getAttribute("data-theme");

        if (themeButton) {
            themeButton.textContent =
                currentTheme === "dark" ? "Light mode" : "Dark mode";

            themeButton.setAttribute(
                "aria-pressed",
                currentTheme === "dark" ? "true" : "false"
            );
        }
    }

    if (themeButton) {
        updateThemeButton();

        themeButton.addEventListener("click", () => {
            const currentTheme =
                document.documentElement.getAttribute("data-theme");

            const newTheme =
                currentTheme === "dark" ? "light" : "dark";

            document.documentElement.setAttribute("data-theme", newTheme);

            try {
                localStorage.setItem("moviezzz-theme", newTheme);
            } catch (error) {
                // Theme still works for this page if storage is unavailable.
            }

            updateThemeButton();
        });
    }
})();

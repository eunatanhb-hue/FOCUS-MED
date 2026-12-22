(() => {
    "use strict";

    const KEY = "focusMedConfiguracoesV1";
    const $ = id => document.getElementById(id);

    const defaults = {
        theme: "light",
        color: "green",
        fontSize: "normal",
        taskNotifications: false,
        alarmNotifications: true,
        dailyGoal: "5",
        weekStart: "monday",
        alarmSound: true,
        reduceMotion: false,
        highContrast: false
    };

    let settings = {...defaults};

    const colorMap = {
        green: "#174c3b",
        sage: "#748d77",
        blue: "#52748b",
        wine: "#855968",
        brown: "#9a8060"
    };

    function load() {
        try {
            const saved = JSON.parse(localStorage.getItem(KEY));
            if (saved && typeof saved === "object") {
                settings = {...defaults, ...saved};
            }
        } catch (error) {
            settings = {...defaults};
        }

        Object.keys(defaults).forEach(key => {
            const element = $(key);
            if (!element) return;

            if (element.type === "checkbox") {
                element.checked = Boolean(settings[key]);
            } else {
                element.value = settings[key];
            }
        });

        applyAppearance();
        updateColors();
        updatePermission();
    }

    function collect() {
        Object.keys(defaults).forEach(key => {
            const element = $(key);
            if (!element) return;
            settings[key] = element.type === "checkbox" ? element.checked : element.value;
        });

        const selected = document.querySelector(".color-choice.active");
        if (selected) settings.color = selected.dataset.color;
    }

    function save(showMessage = true) {
        collect();

        try {
            localStorage.setItem(KEY, JSON.stringify(settings));
            applyAppearance();
            updateColors();

            if (showMessage) {
                $("saveStatus").textContent = "✓ Configurações salvas com sucesso!";
            }
        } catch (error) {
            $("saveStatus").textContent = "Não foi possível salvar as preferências.";
        }
    }

    function applyAppearance() {
        const dark = settings.theme === "dark" ||
            (settings.theme === "auto" && window.matchMedia &&
             window.matchMedia("(prefers-color-scheme: dark)").matches);

        document.body.classList.toggle("dark", dark);
        document.body.classList.toggle("large", settings.fontSize === "large");
        document.body.classList.toggle("small", settings.fontSize === "small");
        document.body.classList.toggle("reduce-motion", Boolean(settings.reduceMotion));
        document.body.classList.toggle("high-contrast", Boolean(settings.highContrast));
    }

    function updateColors() {
        const color = colorMap[settings.color] || colorMap.green;
        document.documentElement.style.setProperty("--green", color);

        document.querySelectorAll(".color-choice").forEach(button => {
            button.classList.toggle("active", button.dataset.color === settings.color);
        });
    }

    function updatePermission() {
        const info = $("permissionInfo");
        const button = $("permissionButton");

        if (!("Notification" in window)) {
            info.textContent = "Este navegador não oferece suporte a notificações.";
            button.disabled = true;
            return;
        }

        button.disabled = false;

        const labels = {
            granted: "Notificações autorizadas neste navegador.",
            denied: "Notificações bloqueadas. Altere a permissão nas configurações do navegador.",
            default: "Aguardando autorização do navegador."
        };

        info.textContent = labels[Notification.permission] || "";
        button.textContent = Notification.permission === "granted"
            ? "Permissão concedida"
            : "Solicitar permissão";
    }

    document.querySelectorAll(".settings-nav a").forEach(link => {
        link.addEventListener("click", () => {
            document.querySelectorAll(".settings-nav a").forEach(item => item.classList.remove("selected"));
            link.classList.add("selected");
        });
    });

    Object.keys(defaults).forEach(key => {
        const element = $(key);
        if (!element) return;

        element.addEventListener("change", () => {
            save();
        });
    });

    document.querySelectorAll(".color-choice").forEach(button => {
        button.addEventListener("click", () => {
            settings.color = button.dataset.color;
            updateColors();
            save();
        });
    });

    $("saveButton").addEventListener("click", () => save(true));

    $("resetButton").addEventListener("click", () => {
        if (!confirm("Deseja realmente restaurar todas as configurações padrão?")) return;

        settings = {...defaults};
        localStorage.removeItem(KEY);
        load();
        saveStatusMessage("Configurações restauradas com sucesso!");
    });

    function saveStatusMessage(message) {
        $("saveStatus").textContent = message;
    }

    $("permissionButton").addEventListener("click", async () => {
        if (!("Notification" in window)) {
            updatePermission();
            return;
        }

        if (Notification.permission === "granted") {
            updatePermission();
            return;
        }

        if (Notification.permission === "denied") {
            updatePermission();
            return;
        }

        try {
            await Notification.requestPermission();
        } catch (error) {
            $("permissionInfo").textContent = "Não foi possível solicitar a permissão.";
        }

        updatePermission();
    });

    if (window.matchMedia) {
        window.matchMedia("(prefers-color-scheme: dark)").addEventListener?.("change", () => {
            if (settings.theme === "auto") applyAppearance();
        });
    }

    load();
})();
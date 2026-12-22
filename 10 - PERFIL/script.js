(() => {
    "use strict";

    const STORAGE_KEY = "focusMedPerfilV2";
    const $ = (id) => document.getElementById(id);

    const fields = ["name", "email", "bio", "goal", "motto", "birth", "instagram"];
    const form = $("profileForm");
    const photoInput = $("photoInput");
    const avatar = $("avatarPreview");
    let photoData = "";

    function showMessage(message) {
        $("saveMessage").textContent = message;
        window.clearTimeout(showMessage.timer);
        showMessage.timer = window.setTimeout(() => {
            $("saveMessage").textContent = "";
        }, 3500);
    }

    function readData() {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
        } catch (error) {
            return {};
        }
    }

    function updatePreview() {
        const name = $("name").value.trim();
        $("displayName").textContent = name || "Seu nome";
        $("displayRole").textContent = $("goal").value.trim() || "Futura estudante de Medicina";
        $("mottoDisplay").textContent = $("motto").value.trim() ||
            "Cada pequeno passo faz parte de uma grande conquista.";
        $("bioCounter").textContent = $("bio").value.length + "/400";
    }

    function saveData(showFeedback = true) {
        const data = {};
        fields.forEach(id => data[id] = $(id).value);
        data.photo = photoData;
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
            updatePreview();
            if (showFeedback) showMessage("Suas informações foram salvas com sucesso!");
            return true;
        } catch (error) {
            showMessage("Não foi possível salvar. A foto pode ser muito grande.");
            return false;
        }
    }

    function loadData() {
        const data = readData();
        fields.forEach(id => {
            if (typeof data[id] === "string") $(id).value = data[id];
        });
        photoData = data.photo || "";
        if (photoData) avatar.src = photoData;
        updatePreview();
    }

    form.addEventListener("submit", (event) => {
        event.preventDefault();
        saveData(true);
    });

    fields.forEach(id => {
        $(id).addEventListener("input", updatePreview);
    });

    $("bio").addEventListener("input", () => {
        $("bioCounter").textContent = $("bio").value.length + "/400";
    });

    photoInput.addEventListener("change", () => {
        const file = photoInput.files && photoInput.files[0];
        if (!file) return;

        if (!file.type.startsWith("image/")) {
            showMessage("Selecione um arquivo de imagem válido.");
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            showMessage("Escolha uma foto de até 2 MB.");
            photoInput.value = "";
            return;
        }

        const reader = new FileReader();
        reader.onload = () => {
            photoData = reader.result;
            avatar.src = photoData;
            saveData(false);
            showMessage("Foto de perfil atualizada!");
        };
        reader.onerror = () => showMessage("Não foi possível carregar essa imagem.");
        reader.readAsDataURL(file);
    });

    $("resetButton").addEventListener("click", () => {
        if (!window.confirm("Deseja limpar os campos do formulário?")) return;
        form.reset();
        photoData = "";
        avatar.src = "../14 - RECURSOS VISUAIS/03 - PERFIL/avatar-padrao.png";
        localStorage.removeItem(STORAGE_KEY);
        updatePreview();
        showMessage("Campos restaurados.");
    });

    loadData();
})();
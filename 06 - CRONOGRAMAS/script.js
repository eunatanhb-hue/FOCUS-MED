(() => {
    "use strict";

    const STORAGE_KEY = "focusMedCronogramasTabelaV1";
    const DAYS = ["Segunda-feira","Terça-feira","Quarta-feira","Quinta-feira","Sexta-feira","Sábado","Domingo"];
    const COLORS = {
        green:"#dce9dd",
        blue:"#dce8ef",
        purple:"#e7e2ef",
        sand:"#f0e8d5",
        rose:"#e9dddd",
        teal:"#dce8e9",
        gray:"#eeeeea"
    };

    const $ = id => document.getElementById(id);
    let schedules = [];
    let activeId = null;
    let selectedCell = null;

    function uid() {
        return "cron_" + Date.now().toString(36) + Math.random().toString(36).slice(2,7);
    }

    function defaultRows() {
        return [
            {time:"08:00",cells:Array(7).fill(null)},
            {time:"08:30",cells:Array(7).fill(null)},
            {time:"09:00",cells:Array(7).fill({text:"INTERVALO",color:"gray"})},
            {time:"09:20",cells:Array(7).fill(null)},
            {time:"10:00",cells:Array(7).fill(null)},
            {time:"10:40",cells:Array(7).fill({text:"REVISÃO",color:"teal"})}
        ];
    }

    function famerpRows() {
        const days = [
            [
                ["Biologia: teoria e anotações", "green"],
                ["Química: teoria e exemplos resolvidos", "green"],
                ["Matemática: teoria e exercícios", "purple"]
            ],
            [
                ["Física: teoria e exemplos", "blue"],
                ["Biologia: questões da VUNESP", "green"],
                ["Português: interpretação e gramática", "rose"]
            ],
            [
                ["Química: teoria e exercícios", "green"],
                ["Física: questões da VUNESP", "blue"],
                ["História: teoria e questões", "sand"]
            ],
            [
                ["Biologia: novo conteúdo", "green"],
                ["Química: exercícios e revisão", "green"],
                ["Inglês: interpretação de textos", "rose"]
            ],
            [
                ["Física: teoria e exercícios", "blue"],
                ["Biologia: revisão e questões", "green"],
                ["Geografia: teoria e questões", "sand"]
            ],
            [
                ["Química: exercícios e questões discursivas", "green"],
                ["Física: exercícios e questões discursivas", "blue"],
                ["Redação: produção de texto e repertório", "rose"]
            ],
            [
                ["Mini-simulado de questões objetivas", "purple"],
                ["Correção do simulado e análise dos erros", "teal"],
                ["Revisão semanal: Biologia, Química e Física", "teal"]
            ]
        ];

        return [
            {
                time: "08:00–10:00",
                cells: days.map(day => ({text: day[0][0], color: day[0][1]}))
            },
            {
                time: "10:00–10:20",
                cells: Array(7).fill(null).map(() => ({
                    text: "INTERVALO",
                    color: "gray"
                }))
            },
            {
                time: "10:20–11:50",
                cells: days.map(day => ({text: day[1][0], color: day[1][1]}))
            },
            {
                time: "19:00–20:30",
                cells: days.map(day => ({text: day[2][0], color: day[2][1]}))
            }
        ];
    }

    function save() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(schedules));
            $("saveIndicator").textContent = "✓ Alterações salvas automaticamente";
        } catch (error) {
            $("saveIndicator").textContent = "Não foi possível salvar as alterações.";
        }
    }

    function load() {
        try {
            const stored = JSON.parse(localStorage.getItem(STORAGE_KEY));
            if (Array.isArray(stored)) schedules = stored;
        } catch (error) {
            schedules = [];
        }

        const presetName = "FAMERP 2028 — Cronograma semanal";
        let preset = schedules.find(item => item.name === presetName);

        if (!preset) {
            preset = {
                id: uid(),
                name: presetName,
                rows: famerpRows(),
                createdAt: new Date().toISOString()
            };

            schedules.unshift(preset);
            save();
            renderCards();
            openSchedule(preset.id);
            return;
        }

        renderCards();
    }

    function createSchedule(name) {
        const schedule = {
            id:uid(),
            name:name,
            rows:defaultRows(),
            createdAt:new Date().toISOString()
        };
        schedules.unshift(schedule);
        save();
        renderCards();
        openSchedule(schedule.id);
    }

    function renderCards() {
        const grid = $("scheduleGrid");
        grid.innerHTML = "";

        $("emptyState").hidden = schedules.length > 0;
        grid.hidden = schedules.length === 0;

        schedules.forEach(schedule => {
            const card = document.createElement("article");
            card.className = "schedule-card";
            card.tabIndex = 0;
            card.innerHTML = `
                <div class="schedule-card-top">
                    <div class="schedule-icon">▦</div>
                    <button class="schedule-menu" type="button" aria-label="Opções do cronograma">···</button>
                </div>
                <h3></h3>
                <p>Tabela semanal de estudos</p>
                <div class="schedule-card-bottom">
                    <span>${schedule.rows.length} horários</span>
                    <span class="schedule-open">ABRIR TABELA →</span>
                </div>`;
            card.querySelector("h3").textContent = schedule.name;

            card.addEventListener("click", () => openSchedule(schedule.id));
            card.addEventListener("keydown", event => {
                if (event.key === "Enter") openSchedule(schedule.id);
            });

            card.querySelector(".schedule-menu").addEventListener("click", event => {
                event.stopPropagation();
                const action = prompt(
                    "Digite a opção desejada:\n1 - Renomear\n2 - Duplicar\n3 - Excluir",
                    "1"
                );
                if (action === "1") renameSchedule(schedule);
                if (action === "2") duplicateSchedule(schedule);
                if (action === "3") deleteSchedule(schedule.id);
            });

            grid.appendChild(card);
        });
    }

    function currentSchedule() {
        return schedules.find(item => item.id === activeId);
    }

    function openSchedule(id) {
        activeId = id;
        const schedule = currentSchedule();
        if (!schedule) return;

        $("listView").hidden = true;
        $("editorView").hidden = false;
        $("editorTitle").textContent = schedule.name;
        renderTable();
        window.scrollTo({top:0,behavior:"smooth"});
    }

    function closeEditor() {
        $("editorView").hidden = true;
        $("listView").hidden = false;
        activeId = null;
        renderCards();
        window.scrollTo({top:0,behavior:"smooth"});
    }

    function renderTable() {
        const schedule = currentSchedule();
        if (!schedule) return;

        $("editorTitle").textContent = schedule.name;
        const body = $("tableBody");
        body.innerHTML = "";

        schedule.rows.forEach((row, rowIndex) => {
            const tr = document.createElement("tr");

            const timeCell = document.createElement("td");
            timeCell.className = "time-cell";

            const timeButton = document.createElement("button");
            timeButton.type = "button";
            timeButton.textContent = row.time;
            timeButton.title = "Clique para alterar o horário";
            timeButton.addEventListener("click", () => editTime(rowIndex));
            timeCell.appendChild(timeButton);

            const remove = document.createElement("button");
            remove.className = "row-delete";
            remove.type = "button";
            remove.textContent = "×";
            remove.title = "Excluir horário";
            remove.addEventListener("click", event => {
                event.stopPropagation();
                if (!confirm("Excluir o horário " + row.time + "?")) return;
                schedule.rows.splice(rowIndex,1);
                save();
                renderTable();
                renderCards();
            });
            timeCell.appendChild(remove);
            tr.appendChild(timeCell);

            DAYS.forEach((day, dayIndex) => {
                const td = document.createElement("td");
                td.className = "activity-cell";

                const activity = row.cells[dayIndex];
                const button = document.createElement("button");
                button.type = "button";

                if (activity && activity.text) {
                    button.textContent = activity.text;
                    button.style.setProperty("--cell-bg", activity.color === "custom"
                        ? activity.customColor || "#dce9dd"
                        : COLORS[activity.color] || COLORS.green);
                    if (activity.text.toUpperCase() === "INTERVALO") button.classList.add("break");
                } else {
                    button.textContent = "+";
                    button.classList.add("empty");
                }

                button.title = day + " · " + row.time + " — Clique para editar";
                button.addEventListener("click", () => editCell(rowIndex,dayIndex));
                td.appendChild(button);
                tr.appendChild(td);
            });

            body.appendChild(tr);
        });
    }

    function editCell(rowIndex,dayIndex) {
        const schedule = currentSchedule();
        const activity = schedule.rows[rowIndex].cells[dayIndex] || {};
        selectedCell = {rowIndex,dayIndex};

        $("modalDescription").textContent =
            DAYS[dayIndex] + " · " + schedule.rows[rowIndex].time;

        $("activityName").value = activity.text || "";
        $("activityColor").value = activity.color || "green";
        $("customColor").value = activity.customColor || "#dce9dd";
        $("customColorWrap").hidden = $("activityColor").value !== "custom";

        $("timeModal").hidden = true;
        $("cellModal").hidden = false;
        $("activityName").focus();
    }

    function closeCellModal() {
        $("cellModal").hidden = true;
        selectedCell = null;
    }

    function saveCell() {
        if (!selectedCell) return;
        const schedule = currentSchedule();
        const text = $("activityName").value.trim();
        const color = $("activityColor").value;

        schedule.rows[selectedCell.rowIndex].cells[selectedCell.dayIndex] = text
            ? {
                text:text,
                color:color,
                customColor:color === "custom" ? $("customColor").value : ""
            }
            : null;

        save();
        renderTable();
        closeCellModal();
    }

    function editTime(index) {
        const schedule = currentSchedule();
        const current = schedule.rows[index].time;

        const value = prompt(
            "Digite o horário (HH:MM ou HH:MM–HH:MM):",
            current
        );

        if (value === null) return;

        const timePattern = /^(?:[01]\d|2[0-3]):[0-5]\d(?:\s*[–-]\s*(?:[01]\d|2[0-3]):[0-5]\d)?$/;

        if (!timePattern.test(value.trim())) {
            alert("Digite um horário válido.");
            return;
        }

        schedule.rows[index].time = value.trim();
        schedule.rows.sort((a,b) => a.time.localeCompare(b.time));
        save();
        renderTable();
    }

    function addRow() {
        $("timeModal").hidden = false;
        $("newTime").focus();
    }

    function confirmAddRow() {
        const schedule = currentSchedule();
        const time = $("newTime").value;

        if (!time) {
            alert("Escolha um horário.");
            return;
        }
        if (schedule.rows.some(row => row.time === time)) {
            alert("Esse horário já existe na tabela.");
            return;
        }

        schedule.rows.push({time:time,cells:Array(7).fill(null)});
        schedule.rows.sort((a,b) => a.time.localeCompare(b.time));
        save();
        renderTable();
        renderCards();
        $("timeModal").hidden = true;
    }

    function renameSchedule(schedule) {
        const name = prompt("Novo nome do cronograma:",schedule.name);
        if (name === null || !name.trim()) return;
        schedule.name = name.trim();
        save();
        renderCards();
        if (activeId === schedule.id) $("editorTitle").textContent = schedule.name;
    }

    function duplicateSchedule(schedule) {
        const copy = JSON.parse(JSON.stringify(schedule));
        copy.id = uid();
        copy.name = schedule.name + " — Cópia";
        copy.createdAt = new Date().toISOString();
        schedules.unshift(copy);
        save();
        renderCards();
        if (activeId) openSchedule(copy.id);
    }

    function deleteSchedule(id) {
        const schedule = schedules.find(item => item.id === id);
        if (!schedule) return;
        if (!confirm('Deseja excluir "' + schedule.name + '"?')) return;

        schedules = schedules.filter(item => item.id !== id);
        save();
        if (activeId === id) closeEditor();
        renderCards();
    }

    $("newSchedule").addEventListener("click", () => {
        const name = prompt("Qual será o nome do seu cronograma?", "FAMERP");
        if (name === null || !name.trim()) return;
        createSchedule(name.trim());
    });

    $("emptyCreate").addEventListener("click", () => $("newSchedule").click());
    $("backButton").addEventListener("click",closeEditor);

    $("renameButton").addEventListener("click",() => {
        const schedule = currentSchedule();
        if (schedule) renameSchedule(schedule);
    });

    $("duplicateButton").addEventListener("click",() => {
        const schedule = currentSchedule();
        if (schedule) duplicateSchedule(schedule);
    });

    $("deleteSchedule").addEventListener("click",() => {
        if (activeId) deleteSchedule(activeId);
    });

    $("addRowButton").addEventListener("click",addRow);
    $("confirmTime").addEventListener("click",confirmAddRow);
    $("cancelTime").addEventListener("click",() => $("timeModal").hidden = true);
    $("closeTimeModal").addEventListener("click",() => $("timeModal").hidden = true);

    $("saveCell").addEventListener("click",saveCell);
    $("closeModal").addEventListener("click",closeCellModal);

    $("clearCell").addEventListener("click",() => {
        if (!selectedCell) return;
        const schedule = currentSchedule();
        schedule.rows[selectedCell.rowIndex].cells[selectedCell.dayIndex] = null;
        save();
        renderTable();
        closeCellModal();
    });

    $("activityColor").addEventListener("change",() => {
        $("customColorWrap").hidden = $("activityColor").value !== "custom";
    });

    $("clearButton").addEventListener("click",() => {
        if (!confirm("Deseja limpar todas as atividades desta tabela? Os horários serão mantidos.")) return;
        const schedule = currentSchedule();
        schedule.rows.forEach(row => row.cells = Array(7).fill(null));
        save();
        renderTable();
    });

    $("cellModal").addEventListener("click",event => {
        if (event.target === $("cellModal")) closeCellModal();
    });

    $("timeModal").addEventListener("click",event => {
        if (event.target === $("timeModal")) $("timeModal").hidden = true;
    });

    document.addEventListener("keydown",event => {
        if (event.key === "Escape") {
            closeCellModal();
            $("timeModal").hidden = true;
        }
        if (event.key === "Enter" && !$("cellModal").hidden &&
            document.activeElement === $("activityName")) saveCell();
    });

    load();
})();
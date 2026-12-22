(function () {
    "use strict";

    const SCHEDULE_KEY = "focusMedCronogramasTabelaV1";
    const ALARM_KEY = "focusMedAlarmesV2";
    const DAYS = [1, 2, 3, 4, 5, 6, 0];

    function readJSON(key, fallback) {
        try {
            const value = JSON.parse(localStorage.getItem(key) || "null");
            return value === null ? fallback : value;
        } catch (error) {
            console.error("FOCUS MED: erro ao ler", key, error);
            return fallback;
        }
    }

    function getCellText(cell) {
        if (typeof cell === "string") return cell.trim();
        if (cell && typeof cell.text === "string") return cell.text.trim();
        return "";
    }

    function getTimes(value) {
        if (typeof value !== "string") return [];
        return value.match(/(?:[01]?\d|2[0-3]):[0-5]\d/g) || [];
    }

    function makeId(scheduleId, day, time) {
        return "fm-cron-" +
            encodeURIComponent(String(scheduleId)) +
            "-" + day + "-" + time.replace(":", "");
    }

    function sync() {
        const data = readJSON(SCHEDULE_KEY, []);
        const schedules = Array.isArray(data)
            ? data
            : (Array.isArray(data.schedules) ? data.schedules : []);

        // Se a estrutura nao for reconhecida, nao altera os alarmes existentes.
        if (!schedules.some(s => s && Array.isArray(s.rows))) {
            console.warn("FOCUS MED: estrutura de cronogramas nao reconhecida.");
            return;
        }

        const desired = new Map();

        schedules.forEach((schedule, scheduleIndex) => {
            const scheduleId = schedule.id || ("schedule-" + scheduleIndex);
            const scheduleName = schedule.name || "Meu cronograma";

            schedule.rows.forEach((row, rowIndex) => {
                if (!row || !Array.isArray(row.cells)) return;

                const times = getTimes(row.time || "");
                if (!times.length) return;

                row.cells.forEach((cell, columnIndex) => {
                    const subject = getCellText(cell);
                    if (!subject) return;

                    const day = DAYS[columnIndex];
                    const isBreak = /intervalo|pausa|descanso/i.test(subject);
                    const firstTime = times[0];
                    const lastTime = times.length > 1
                        ? times[times.length - 1]
                        : null;

                    function add(time, kind, title, category, priority) {
                        if (!time) return;

                        const id = makeId(scheduleId, day, time);
                        const alarm = {
                            id,
                            title,
                            time,
                            category,
                            note: scheduleName + " — " + subject,
                            days: [day],
                            sound: true,
                            active: true,
                            managedBy: "cronograma",
                            scheduleId: String(scheduleId),
                            scheduleName
                        };

                        const old = desired.get(id);
                        if (!old || priority > old.priority) {
                            desired.set(id, { alarm, priority });
                        }
                    }

                    if (isBreak) {
                        add(
                            firstTime,
                            "break-start",
                            "INTERVALO!",
                            "Pausa",
                            4
                        );
                    } else {
                        add(
                            firstTime,
                            "study-start",
                            "HORA DE ESTUDAR: " + subject,
                            "Estudos",
                            3
                        );
                    }

                    if (lastTime && lastTime !== firstTime) {
                        if (isBreak) {
                            add(
                                lastTime,
                                "break-end",
                                "RETORNO AOS ESTUDOS!",
                                "Estudos",
                                2
                            );
                        } else {
                            add(
                                lastTime,
                                "study-end",
                                "Fim do bloco: " + subject,
                                "Encerramento",
                                1
                            );
                        }
                    }
                });
            });
        });

        const generated = Array.from(desired.values()).map(x => x.alarm);
        const desiredIds = new Set(generated.map(a => a.id));
        const current = readJSON(ALARM_KEY, []);

        if (!Array.isArray(current)) {
            console.error("FOCUS MED: lista de alarmes invalida. Sincronizacao cancelada.");
            return;
        }

        // Preserva alarmes avulsos e atualiza somente os vinculados ao cronograma.
        const manual = current.filter(a => a.managedBy !== "cronograma");
        const merged = manual.concat(generated);

        localStorage.setItem(ALARM_KEY, JSON.stringify(merged));

        console.info(
            "FOCUS MED: sincronizacao concluida.",
            generated.length,
            "alarmes vinculados."
        );

        window.dispatchEvent(new CustomEvent("focusmed:alarms-synced", {
            detail: { count: generated.length }
        }));
    }

    // Observa os salvamentos do cronograma sem modificar sua estrutura.
    const originalSetItem = Storage.prototype.setItem;

    Storage.prototype.setItem = function (key, value) {
        originalSetItem.call(this, key, value);

        if (key === SCHEDULE_KEY && this === localStorage) {
            try {
                sync();
            } catch (error) {
                console.error("FOCUS MED: falha na sincronizacao.", error);
            }
        }
    };

    window.FocusMedScheduleAlarmSync = sync;

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", sync);
    } else {
        sync();
    }
})();
(function(){
"use strict";

const KEY = "focusMedAlarmesV2";
const $ = id => document.getElementById(id);
const dayNames = ["Dom","Seg","Ter","Qua","Qui","Sex","Sáb"];
const fullDays = ["Domingo","Segunda-feira","Terça-feira","Quarta-feira","Quinta-feira","Sexta-feira","Sábado"];

let alarms = [];
let filter = "all";
let selectedDay = new Date().getDay();
let fired = {};
let audioContext = null;
let soundTimer = null;
let ringingAlarm = null;
let snoozeTimer = null;
let audioUnlocked = false;

try {
    alarms = JSON.parse(localStorage.getItem(KEY) || "[]");
} catch(e) {
    alarms = [];
}
if (!Array.isArray(alarms)) alarms = [];

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g,c=>({
        "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"
    }[c]));
}

function toast(message) {
    const el = $("toast");
    el.textContent = message;
    el.classList.add("show");
    setTimeout(()=>el.classList.remove("show"),3000);
}

function save() {
    try {
        localStorage.setItem(KEY,JSON.stringify(alarms));
    } catch(e) {
        toast("Não foi possível salvar os alarmes.");
    }
    render();
    renderCalendar();
}

function openModal(alarm) {
    $("alarmForm").reset();
    $("alarmId").value = alarm?.id || "";
    $("modalTitle").textContent = alarm ? "Editar alarme" : "Novo alarme";
    $("alarmTitle").value = alarm?.title || "";
    $("alarmTime").value = alarm?.time || "08:00";
    $("alarmCategory").value = alarm?.category || "Estudos";
    $("alarmNote").value = alarm?.note || "";
    $("alarmSound").checked = alarm?.sound !== false;

    document.querySelectorAll("#days input").forEach(input=>{
        input.checked = !!alarm?.days?.includes(Number(input.value));
    });

    $("modalOverlay").classList.add("show");
}

function closeModal() {
    $("modalOverlay").classList.remove("show");
}

function appliesToday(alarm,day) {
    return Array.isArray(alarm.days) &&
        alarm.days.includes(day);
}

function render() {
    const list = $("alarmList");

    let shown = alarms.filter(a =>
        filter === "all" ||
        (filter === "active" && a.active) ||
        (filter === "inactive" && !a.active)
    );

    shown.sort((a,b)=>a.time.localeCompare(b.time));

    list.innerHTML = shown.map(a=>`
        <article class="alarm-card ${a.active?"":"disabled"}">
            <div class="alarm-main">
                <div class="alarm-time">${escapeHTML(a.time)}</div>
                <div class="alarm-info">
                    <h3>${escapeHTML(a.title)}</h3>
                    <p>${a.days?.length===7
                        ?"Todos os dias"
                        :a.days?.length
                        ?a.days.map(d=>dayNames[d]).join(" · ")
                        :"Apenas uma vez"}
                        ${a.note?" · "+escapeHTML(a.note):""}
                    </p>
                    <span class="category">${escapeHTML(a.category||"Outros")}</span>
                </div>
            </div>
            <div class="alarm-actions">
                <input class="toggle" type="checkbox" aria-label="Ativar alarme"
                    data-toggle="${escapeHTML(a.id)}" ${a.active?"checked":""}>
                <button class="icon-button" data-edit="${escapeHTML(a.id)}" aria-label="Editar">✎</button>
                <button class="icon-button" data-delete="${escapeHTML(a.id)}" aria-label="Excluir">⌫</button>
            </div>
        </article>
    `).join("");

    $("emptyState").style.display = alarms.length ? "none" : "block";
    list.style.display = shown.length ? "grid" : "none";

    $("totalAlarms").textContent = alarms.length;
    $("activeAlarms").textContent = alarms.filter(a=>a.active).length;

    updateNextAlarm();
}

function updateNextAlarm() {
    const now = new Date();
    const current = now.getHours()*60+now.getMinutes();

    const candidates = alarms.filter(a=>a.active).map(a=>{
        const minutes = Number(a.time.slice(0,2))*60+
            Number(a.time.slice(3,5));
        let daysAhead = 0;

        if (a.days?.length) {
            let found = false;
            for(let offset=0;offset<7;offset++){
                const day = (now.getDay()+offset)%7;
                const valid = a.days.includes(day);
                if(valid && (offset>0 || minutes>=current)){
                    daysAhead=offset;
                    found=true;
                    break;
                }
            }
            if(!found) return null;
        } else if(minutes<current) {
            daysAhead=1;
        }

        return {time:a.time,minutes,daysAhead};
    }).filter(Boolean).sort((a,b)=>
        a.daysAhead-b.daysAhead || a.minutes-b.minutes
    );

    const next = candidates[0];
    $("nextAlarm").textContent = next
        ? next.time + (next.daysAhead===0 ? "" : " · "+next.daysAhead+"d")
        : "--:--";
}

function renderCalendar() {
    const container = $("weeklyCalendar");
    if(!container) return;

    const today = new Date();
    const mondayOffset = (today.getDay()+6)%7;
    const monday = new Date(today);
    monday.setDate(today.getDate()-mondayOffset);

    $("calendarCurrent").textContent =
        monday.toLocaleDateString("pt-BR",{day:"2-digit",month:"short"})+
        " – "+new Date(monday.getTime()+6*86400000)
        .toLocaleDateString("pt-BR",{day:"2-digit",month:"short"});

    container.innerHTML = "";

    for(let i=0;i<7;i++){
        const date = new Date(monday);
        date.setDate(monday.getDate()+i);
        const day = date.getDay();
        const dayAlarms = alarms.filter(a=>
            a.active && appliesToday(a,day)
        ).sort((a,b)=>a.time.localeCompare(b.time));

        const isToday = date.toDateString()===today.toDateString();

        const card = document.createElement("button");
        card.type = "button";
        card.className = "calendar-day"+
            (isToday?" today":"")+
            (selectedDay===day?" selected":"");

        card.innerHTML = `
            <span class="calendar-day-name">${fullDays[day]}</span>
            <span class="calendar-day-date">${date.toLocaleDateString("pt-BR",{day:"2-digit",month:"short"})}</span>
            ${dayAlarms.length
                ?dayAlarms.map(a=>`
                    <span class="calendar-event ${a.category==="Pausa"?"pause":""}">
                        ${escapeHTML(a.time)} · ${escapeHTML(a.title)}
                    </span>`).join("")
                :'<span class="calendar-empty">Sem alarmes</span>'}
        `;

        card.addEventListener("click",()=>{
            selectedDay=day;
            renderCalendar();
            renderDayAlarms(day);
        });

        container.appendChild(card);
    }
}

function renderDayAlarms(day) {
    const list = $("alarmList");
    const dayAlarms = alarms.filter(a=>
        a.active && appliesToday(a,day)
    ).sort((a,b)=>a.time.localeCompare(b.time));

    filter = "all";
    document.querySelectorAll(".filter").forEach(b=>
        b.classList.toggle("active",b.dataset.filter==="all")
    );

    list.innerHTML = dayAlarms.map(a=>`
        <article class="alarm-card">
            <div class="alarm-main">
                <div class="alarm-time">${escapeHTML(a.time)}</div>
                <div class="alarm-info">
                    <h3>${escapeHTML(a.title)}</h3>
                    <p>${escapeHTML(a.note||"Alarme programado")}</p>
                    <span class="category">${escapeHTML(a.category||"Outros")}</span>
                </div>
            </div>
        </article>
    `).join("");

    $("emptyState").style.display = dayAlarms.length ? "none" : "block";
    list.style.display = dayAlarms.length ? "grid" : "none";

    let note = document.getElementById("calendarFilterNote");
    if(!note){
        note=document.createElement("p");
        note.id="calendarFilterNote";
        note.className="calendar-filter-note";
        $("alarmList").before(note);
    }
    note.textContent="Programação de "+fullDays[day]+". Use os filtros para voltar à lista completa.";
}

function playBeep() {
    try {
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if(!Ctx) return;

        audioContext = audioContext || new Ctx();

        if(audioContext.state==="suspended") {
            audioContext.resume();
        }

        const now = audioContext.currentTime;

        [0,0.35,0.7].forEach(delay=>{
            const oscillator=audioContext.createOscillator();
            const gain=audioContext.createGain();

            oscillator.type="sine";
            oscillator.frequency.value=880;

            gain.gain.setValueAtTime(0.001,now+delay);
            gain.gain.exponentialRampToValueAtTime(0.22,now+delay+0.04);
            gain.gain.exponentialRampToValueAtTime(0.001,now+delay+0.28);

            oscillator.connect(gain);
            gain.connect(audioContext.destination);

            oscillator.start(now+delay);
            oscillator.stop(now+delay+0.3);
        });
    } catch(e) {
        console.warn("Áudio indisponível:",e);
    }
}

async function unlockAudio() {
    try {
        const Ctx=window.AudioContext||window.webkitAudioContext;
        if(!Ctx) return false;

        audioContext=audioContext||new Ctx();
        await audioContext.resume();
        audioUnlocked=audioContext.state==="running";

        if(audioUnlocked) playBeep();
        return audioUnlocked;
    } catch(e) {
        return false;
    }
}

function startSound() {
    stopSound();
    playBeep();
    soundTimer=setInterval(playBeep,1400);
}

function stopSound() {
    if(soundTimer){
        clearInterval(soundTimer);
        soundTimer=null;
    }
    if(navigator.vibrate) navigator.vibrate(0);
}

function getAlertTitle(alarm) {
    const category=(alarm.category||"").toLowerCase();
    const title=(alarm.title||"").toLowerCase();

    if(category==="pausa" || title.includes("intervalo") || title.includes("pausa"))
        return "INTERVALO!";

    if(title.includes("simulado"))
        return "HORA DO SIMULADO!";

    if(title.includes("redação"))
        return "HORA DA REDAÇÃO!";

    if(title.includes("revisão") || title.includes("revisao"))
        return "HORA DA REVISÃO!";

    if(category==="estudos")
        return "HORA DE ESTUDAR!";

    return alarm.title.toUpperCase();
}

function showAlarm(alarm) {
    ringingAlarm=alarm;

    $("ringingTime").textContent=alarm.time;
    $("ringingTitle").textContent=getAlertTitle(alarm);
    $("ringingNote").textContent=alarm.note||alarm.title;
    $("ringingCategory").textContent=(alarm.category||"LEMBRETE").toUpperCase();

    $("alarmRinging").hidden=false;
    document.title="⏰ "+getAlertTitle(alarm)+" | FOCUS MED";

    startSound();

    if(navigator.vibrate){
        navigator.vibrate([500,300,500,300,900]);
    }

    if("Notification" in window && Notification.permission==="granted"){
        try{
            const notification=new Notification("FOCUS MED · "+getAlertTitle(alarm),{
                body:alarm.title+(alarm.note?" — "+alarm.note:""),
                tag:"focus-med-"+alarm.id,
                requireInteraction:true
            });

            notification.onclick=()=>{
                window.focus();
                $("alarmRinging").hidden=false;
                notification.close();
            };
        }catch(e){}
    }
}

function dismissAlarm() {
    stopSound();
    ringingAlarm=null;
    $("alarmRinging").hidden=true;
    document.title="Alarmes | FOCUS MED";
}

function snoozeAlarm() {
    if(!ringingAlarm) return;

    const alarm={...ringingAlarm};
    dismissAlarm();

    if(snoozeTimer) clearTimeout(snoozeTimer);

    toast("Alarme adiado por 5 minutos.");

    snoozeTimer=setTimeout(()=>{
        showAlarm({
            ...alarm,
            title:alarm.title+" · Lembrete adiado"
        });
    },5*60*1000);
}

function checkAlarms() {
    const now=new Date();
    const date=now.toDateString();
    const time=String(now.getHours()).padStart(2,"0")+":"+
        String(now.getMinutes()).padStart(2,"0");

    alarms.forEach(a=>{
        if(!a.active || a.time!==time) return;

        if(a.days?.length && !a.days.includes(now.getDay())) return;

        const key=a.id+"-"+date+"-"+time;
        if(fired[key]) return;

        fired[key]=true;

        if(a.sound!==false) showAlarm(a);
        else {
            showAlarm({...a,sound:false});
        }

        if(!a.days?.length){
            a.active=false;
            save();
        }
    });
}

$("addAlarm").addEventListener("click",()=>openModal());
$("emptyAdd").addEventListener("click",()=>openModal());
$("closeModal").addEventListener("click",closeModal);
$("cancelModal").addEventListener("click",closeModal);

$("modalOverlay").addEventListener("click",e=>{
    if(e.target===$("modalOverlay")) closeModal();
});

$("alarmForm").addEventListener("submit",e=>{
    e.preventDefault();

    const id=$("alarmId").value;
    const alarm={
        id:id||((window.crypto?.randomUUID?.())||String(Date.now())),
        title:$("alarmTitle").value.trim(),
        time:$("alarmTime").value,
        category:$("alarmCategory").value,
        note:$("alarmNote").value.trim(),
        days:[...document.querySelectorAll("#days input:checked")].map(i=>Number(i.value)),
        sound:$("alarmSound").checked,
        active:true
    };

    if(!alarm.title||!alarm.time) return;

    const index=alarms.findIndex(a=>a.id===id);
    if(index>=0) alarms[index]={...alarms[index],...alarm};
    else alarms.push(alarm);

    save();
    closeModal();
    toast(index>=0?"Alarme atualizado!":"Alarme criado!");
});

$("alarmList").addEventListener("click",e=>{
    const edit=e.target.closest("[data-edit]");
    const del=e.target.closest("[data-delete]");

    if(edit){
        const alarm=alarms.find(a=>a.id===edit.dataset.edit);
        if(alarm) openModal(alarm);
    }

    if(del){
        const alarm=alarms.find(a=>a.id===del.dataset.delete);
        if(alarm&&confirm("Deseja excluir o alarme \""+alarm.title+"\"?")){
            alarms=alarms.filter(a=>a.id!==alarm.id);
            save();
            toast("Alarme excluído.");
        }
    }
});

$("alarmList").addEventListener("change",e=>{
    if(e.target.matches("[data-toggle]")){
        const alarm=alarms.find(a=>a.id===e.target.dataset.toggle);
        if(alarm){
            alarm.active=e.target.checked;
            save();
            toast(alarm.active?"Alarme ativado.":"Alarme desativado.");
        }
    }
});

document.querySelectorAll(".filter").forEach(button=>{
    button.addEventListener("click",()=>{
        filter=button.dataset.filter;
        const note=$("calendarFilterNote");
        if(note) note.remove();

        document.querySelectorAll(".filter").forEach(b=>
            b.classList.toggle("active",b===button)
        );
        render();
    });
});

$("notificationButton").addEventListener("click",async()=>{
    const audioOk=await unlockAudio();

    let notificationMessage="";

    if(!("Notification" in window)){
        notificationMessage="Este navegador não oferece notificações.";
    } else {
        try {
            const permission=await Notification.requestPermission();
            notificationMessage=permission==="granted"
                ?"Notificações autorizadas."
                :"Permissão de notificações não concedida.";
        } catch(e) {
            notificationMessage="Não foi possível ativar as notificações.";
        }
    }

    toast(notificationMessage+(audioOk?" Som ativado.":" Clique novamente para liberar o áudio."));
});

$("dismissAlarm").addEventListener("click",dismissAlarm);
$("snoozeAlarm").addEventListener("click",snoozeAlarm);

$("menuToggle").addEventListener("click",()=>
    $("sidebar").classList.toggle("open")
);

document.addEventListener("keydown",e=>{
    if(e.key==="Escape"){
        if(ringingAlarm) dismissAlarm();
        else closeModal();
    }
});

document.addEventListener("visibilitychange",()=>{
    if(!document.hidden) checkAlarms();
});

window.addEventListener("focus",checkAlarms);

render();
renderCalendar();
checkAlarms();

setInterval(()=>{
    checkAlarms();
    updateNextAlarm();
},1000);

})();
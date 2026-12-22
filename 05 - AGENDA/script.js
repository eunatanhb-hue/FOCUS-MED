document.addEventListener('DOMContentLoaded', () => {
    const STORAGE = 'focusMedAgendaV1';
    const $ = id => document.getElementById(id);
    const today = new Date();
    today.setHours(0,0,0,0);

    let events = [];
    try { events = JSON.parse(localStorage.getItem(STORAGE) || '[]'); }
    catch { events = []; }

    let current = new Date(today.getFullYear(), today.getMonth(), 1);
    let selected = new Date(today);
    const pad = n => String(n).padStart(2,'0');
    const dateKey = d => `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
    const parseDate = s => { const [y,m,d] = s.split('-').map(Number); return new Date(y,m-1,d); };
    const sameDay = (a,b) => dateKey(a) === dateKey(b);
    const monthNames = ['janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'];
    const categoryNames = {study:'Estudos',personal:'Pessoal',exam:'Provas e simulados',other:'Outros'};
    const save = () => localStorage.setItem(STORAGE, JSON.stringify(events));
    const escapeHTML = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    function render() {
        $('monthTitle').textContent = `${monthNames[current.getMonth()]} de ${current.getFullYear()}`;
        const first = new Date(current.getFullYear(),current.getMonth(),1);
        const start = new Date(first);
        start.setDate(1-first.getDay());
        const grid = $('calendarGrid');
        grid.innerHTML = '';

        for (let i=0;i<42;i++) {
            const d = new Date(start);
            d.setDate(start.getDate()+i);
            const key = dateKey(d);
            const dayEvents = events.filter(e => e.date === key).sort((a,b) => (a.time||'').localeCompare(b.time||''));
            const cell = document.createElement('button');
            cell.type = 'button';
            cell.className = 'day' + (d.getMonth() !== current.getMonth() ? ' muted' : '') + (sameDay(d,today) ? ' today' : '') + (sameDay(d,selected) ? ' selected' : '');
            cell.innerHTML = `<span class="day-number">${d.getDate()}</span><span class="day-events">${dayEvents.slice(0,3).map(e=>`<span class="day-event ${e.category}">${escapeHTML(e.title)}</span>`).join('')}</span>`;
            cell.addEventListener('click',()=>{selected=d;render();});
            grid.appendChild(cell);
        }

        const monthEvents = events.filter(e => { const d=parseDate(e.date); return d.getMonth()===current.getMonth() && d.getFullYear()===current.getFullYear(); });
        $('monthTotal').textContent = monthEvents.length;
        $('todayTotal').textContent = events.filter(e=>e.date===dateKey(today)).length;
        $('upcomingTotal').textContent = events.filter(e=>parseDate(e.date)>=today).length;

        $('selectedTitle').textContent = `Compromissos de ${selected.toLocaleDateString('pt-BR',{day:'2-digit',month:'long'})}`;
        const selectedEvents = events.filter(e=>e.date===dateKey(selected)).sort((a,b)=>(a.time||'').localeCompare(b.time||''));
        const list = $('eventList');
        if (!selectedEvents.length) {
            list.innerHTML = '<div class="empty">Nenhum compromisso para este dia. Que tal organizar sua rotina?</div>';
        } else {
            list.innerHTML = selectedEvents.map(e=>`
                <article class="event-card">
                    <div class="event-time">${e.time || 'Dia todo'}</div>
                    <div class="event-marker ${e.category}"></div>
                    <div class="event-info"><strong>${escapeHTML(e.title)}</strong><p>${categoryNames[e.category] || 'Outros'}${e.description ? ' · '+escapeHTML(e.description) : ''}</p></div>
                    <div class="event-actions"><button data-edit="${e.id}">Editar</button><button data-delete="${e.id}">Excluir</button></div>
                </article>`).join('');
        }
        list.querySelectorAll('[data-edit]').forEach(b=>b.addEventListener('click',()=>openModal(b.dataset.edit)));
        list.querySelectorAll('[data-delete]').forEach(b=>b.addEventListener('click',()=>removeEvent(b.dataset.delete)));
    }

    function openModal(id) {
        $('eventForm').reset();
        $('eventId').value = '';
        $('eventDate').value = dateKey(selected);
        $('modalTitle').textContent = 'Novo compromisso';
        if (id) {
            const e = events.find(x=>x.id===id);
            if (!e) return;
            $('eventId').value=e.id;
            $('eventName').value=e.title;
            $('eventDate').value=e.date;
            $('eventTime').value=e.time||'';
            $('eventCategory').value=e.category;
            $('eventDescription').value=e.description||'';
            $('modalTitle').textContent='Editar compromisso';
        }
        $('eventModal').classList.add('open');
        $('overlay').classList.add('open');
        $('eventModal').setAttribute('aria-hidden','false');
        $('eventName').focus();
    }

    function closeModal() {
        $('eventModal').classList.remove('open');
        $('overlay').classList.remove('open');
        $('eventModal').setAttribute('aria-hidden','true');
    }

    function removeEvent(id) {
        if (!confirm('Deseja excluir este compromisso?')) return;
        events=events.filter(e=>e.id!==id);
        save();render();
    }

    $('eventForm').addEventListener('submit',e=>{
        e.preventDefault();
        const id=$('eventId').value;
        const item={
            id:id || (crypto.randomUUID ? crypto.randomUUID() : String(Date.now())),
            title:$('eventName').value.trim(),
            date:$('eventDate').value,
            time:$('eventTime').value,
            category:$('eventCategory').value,
            description:$('eventDescription').value.trim()
        };
        if (!item.title || !item.date) return;
        if (id) events=events.map(e=>e.id===id?item:e);
        else events.push(item);
        selected=parseDate(item.date);
        current=new Date(selected.getFullYear(),selected.getMonth(),1);
        save();closeModal();render();
    });

    $('newEvent').addEventListener('click',()=>openModal());
    $('addSelected').addEventListener('click',()=>openModal());
    $('closeModal').addEventListener('click',closeModal);
    $('cancelModal').addEventListener('click',closeModal);
    $('overlay').addEventListener('click',closeModal);
    $('prevMonth').addEventListener('click',()=>{current.setMonth(current.getMonth()-1);render();});
    $('nextMonth').addEventListener('click',()=>{current.setMonth(current.getMonth()+1);render();});
    $('goToday').addEventListener('click',()=>{selected=new Date(today);current=new Date(today.getFullYear(),today.getMonth(),1);render();});

    const sidebar=$('sidebar'), overlay=$('mobileOverlay'), mobileMenu=$('mobileMenu');
    mobileMenu?.addEventListener('click',()=>{sidebar.classList.toggle('open');});
    render();
});
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nomeUsuario = $_SESSION['nome'] ?? $_SESSION['usuario_nome'] ?? 'Estudante';
$primeiroNome = explode(' ', trim($nomeUsuario))[0] ?: 'Estudante';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#123e32">
<title>Alarmes | FOCUS MED</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app">
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-symbol">F</div>
        <div><strong>FOCUS MED</strong><small>FAMERP 2028</small></div>
    </div>
    <div class="menu-label">MENU PRINCIPAL</div>
    <nav>
        <a href="../04 - INÍCIO/">⌂ <span>Início</span></a>
        <a href="../05 - AGENDA/">▦ <span>Agenda</span></a>
        <a href="../06 - CRONOGRAMAS/">▤ <span>Cronogramas</span></a>
        <a class="active" href="./">◷ <span>Alarmes</span></a>
        <a href="../08 - TAREFAS E METAS/">✓ <span>Tarefas e metas</span></a>
        <a href="../09 - ANOTAÇÕES/">✎ <span>Anotações</span></a>
    </nav>
    <div class="menu-label secondary-label">PESSOAL</div>
    <nav>
        <a href="../10 - PERFIL/">♙ <span>Meu perfil</span></a>
        <a href="../11 - CONFIGURAÇÕES/">⚙ <span>Configurações</span></a>
    </nav>
    <div class="sidebar-bottom">
        <div class="sidebar-note">“A constância constrói o extraordinário.”</div>
        <small>FOCUS MED · 2027</small>
    </div>
</aside>

<main class="main">
<header class="topbar">
    <button class="menu-toggle" id="menuToggle" aria-label="Abrir menu">☰</button>
    <div class="breadcrumb">FOCUS MED <span>/</span> Organização <span>/</span> <b>Alarmes</b></div>
    <div class="top-user"><div class="user-avatar"><?php echo strtoupper(substr($primeiroNome,0,1)); ?></div><span><?php echo htmlspecialchars($primeiroNome, ENT_QUOTES, 'UTF-8'); ?></span></div>
</header>

<section class="content">
    <div class="page-heading">
        <div>
            <div class="eyebrow">DISCIPLINA E CONSTÂNCIA</div>
            <h1>Meus alarmes<span>.</span></h1>
            <p>Organize seus horários e mantenha sua rotina em movimento.</p>
        </div>
        <button class="primary-button" id="addAlarm">＋ Novo alarme</button>
    </div>

    <section class="welcome-card">
        <div>
            <span class="welcome-label">SUA ROTINA, NO SEU TEMPO</span>
            <h2>Pequenos lembretes.<br>Grandes conquistas.</h2>
            <p>Configure seus horários para estudar, fazer pausas e cuidar de você.</p>
        </div>
        <div class="clock-decoration"><span>◷</span></div>
    </section>

    <div class="stats">
        <article class="stat-card"><div class="stat-icon">◷</div><div><span>Alarmes cadastrados</span><strong id="totalAlarms">0</strong></div></article>
        <article class="stat-card"><div class="stat-icon">✓</div><div><span>Alarmes ativos</span><strong id="activeAlarms">0</strong></div></article>
        <article class="stat-card"><div class="stat-icon">☼</div><div><span>Próximo horário</span><strong class="next-stat" id="nextAlarm">--:--</strong></div></article>
    </div>

    <section class="calendar-section">
        <div class="section-heading">
            <div>
                <span class="eyebrow">VISÃO DA SUA ROTINA</span>
                <h2>Calendário semanal</h2>
            </div>
            <span class="calendar-current" id="calendarCurrent"></span>
        </div>
        <div class="weekly-calendar" id="weeklyCalendar"></div>
        <p class="calendar-help">Os alarmes aparecem automaticamente nos dias selecionados. Clique em um dia para visualizar sua programação.</p>
    </section>
    <section class="alarms-section">
        <div class="section-heading">
            <div><span class="eyebrow">SEUS LEMBRETES</span><h2>Programação</h2></div>
            <button class="text-button" id="notificationButton">♧ Ativar notificações</button>
        </div>
        <div class="filters">
            <button class="filter active" data-filter="all">Todos</button>
            <button class="filter" data-filter="active">Ativos</button>
            <button class="filter" data-filter="inactive">Desativados</button>
        </div>
        <div id="alarmList" class="alarm-list"></div>
        <div id="emptyState" class="empty-state">
            <div class="empty-icon">◷</div>
            <h3>Nenhum alarme por aqui</h3>
            <p>Adicione seu primeiro lembrete e comece a organizar sua rotina.</p>
            <button class="primary-button" id="emptyAdd">Criar primeiro alarme</button>
        </div>
    </section>
    <footer>FOCUS MED <span>•</span> Seu foco de hoje constrói seu amanhã.</footer>
</section>
</main>
</div>

<div class="modal-overlay" id="modalOverlay">
    <section class="modal">
        <div class="modal-heading">
            <div><span class="eyebrow">ORGANIZE SUA ROTINA</span><h2 id="modalTitle">Novo alarme</h2></div>
            <button class="close-modal" id="closeModal">×</button>
        </div>
        <form id="alarmForm">
            <input type="hidden" id="alarmId">
            <label for="alarmTitle">Nome do lembrete</label>
            <input id="alarmTitle" type="text" maxlength="70" placeholder="Ex.: Iniciar estudos" required>
            <div class="form-row">
                <div><label for="alarmTime">Horário</label><input id="alarmTime" type="time" required></div>
                <div><label for="alarmCategory">Categoria</label>
                    <select id="alarmCategory">
                        <option value="Estudos">Estudos</option>
                        <option value="Pausa">Pausa</option>
                        <option value="Pessoal">Pessoal</option>
                        <option value="Saúde">Saúde</option>
                        <option value="Outros">Outros</option>
                    </select>
                </div>
            </div>
            <label>Repetir em</label>
            <div class="days" id="days">
                <label><input type="checkbox" value="0"> D</label>
                <label><input type="checkbox" value="1"> S</label>
                <label><input type="checkbox" value="2"> T</label>
                <label><input type="checkbox" value="3"> Q</label>
                <label><input type="checkbox" value="4"> Q</label>
                <label><input type="checkbox" value="5"> S</label>
                <label><input type="checkbox" value="6"> S</label>
            </div>
            <label for="alarmNote">Observações <span class="optional">(opcional)</span></label>
            <textarea id="alarmNote" rows="3" placeholder="Adicione uma observação..."></textarea>
            <label class="sound-option"><input type="checkbox" id="alarmSound" checked> Tocar som quando o alarme disparar</label>
            <div class="modal-actions">
                <button type="button" class="cancel-button" id="cancelModal">Cancelar</button>
                <button type="submit" class="primary-button">Salvar alarme</button>
            </div>
        </form>
    </section>
</div>

<div class="ringing-overlay" id="alarmRinging" aria-live="assertive" role="alertdialog" aria-modal="true" hidden>
    <div class="ringing-card">
        <div class="ringing-icon">◷</div>
        <span class="eyebrow">FOCUS MED · SEU MOMENTO</span>
        <div class="ringing-time" id="ringingTime">08:00</div>
        <h1 id="ringingTitle">HORA DE ESTUDAR!</h1>
        <p id="ringingNote">Seu próximo passo começa agora.</p>
        <div class="ringing-category" id="ringingCategory">ESTUDOS</div>
        <div class="ringing-actions">
            <button type="button" class="ringing-snooze" id="snoozeAlarm">Adiar 5 minutos</button>
            <button type="button" class="ringing-dismiss" id="dismissAlarm">Desligar alarme</button>
        </div>
    </div>
</div>
<div class="toast" id="toast"></div>
<script src="script.js"></script>
</body>
</html>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nome = $_SESSION['nome'] ?? $_SESSION['usuario_nome'] ?? 'Estudante';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agenda | FOCUS MED</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>
<div class="layout">
<aside class="sidebar" id="sidebar">
    <div class="brand"><div class="brand-symbol">F</div><div><strong>FOCUS MED</strong><span>FAMERP 2028</span></div></div>
    <div class="menu-label">MENU PRINCIPAL</div>
    <nav class="menu">
        <a class="menu-item" href="../04 - INÍCIO/index.php"><span>⌂</span> Início</a>
        <a class="menu-item active" href="index.php"><span>▦</span> Agenda</a>
        <a class="menu-item" href="../06 - CRONOGRAMAS/index.php"><span>◷</span> Cronogramas</a>
        <a class="menu-item" href="../07 - ALARMES/index.php"><span>◉</span> Alarmes</a>
        <a class="menu-item" href="../08 - TAREFAS E METAS/index.php"><span>✓</span> Tarefas e metas</a>
        <a class="menu-item" href="../09 - ANOTAÇÕES/index.php"><span>▤</span> Anotações</a>
    </nav>
    <div class="menu-label secondary-label">PESSOAL</div>
    <nav class="menu">
        <a class="menu-item" href="../10 - PERFIL/index.php"><span>◎</span> Meu perfil</a>
        <a class="menu-item" href="../11 - CONFIGURAÇÕES/index.php"><span>⚙</span> Configurações</a>
    </nav>
    <div class="sidebar-bottom">“A constância constrói aquilo que a motivação começa.”<small>SUA JORNADA, SEU FUTURO.</small></div>
</aside>

<main class="main-content">
<header class="topbar">
    <button class="mobile-menu" id="mobileMenu">☰</button>
    <div class="breadcrumb">FOCUS MED <span>/</span> Agenda</div>
    <div class="user"><?= htmlspecialchars(explode(' ', trim($nome))[0]) ?></div>
</header>

<div class="page">
    <section class="heading">
        <div><span class="kicker">ORGANIZAÇÃO E PLANEJAMENTO</span><h1>Minha <em>agenda.</em></h1>
        <p>Organize seus compromissos e acompanhe sua rotina de estudos.</p></div>
        <button class="primary" id="newEvent">+ Novo compromisso</button>
    </section>

    <section class="stats">
        <div class="stat"><span>COMPROMISSOS NO MÊS</span><strong id="monthTotal">0</strong></div>
        <div class="stat"><span>COMPROMISSOS HOJE</span><strong id="todayTotal">0</strong></div>
        <div class="stat"><span>PRÓXIMOS COMPROMISSOS</span><strong id="upcomingTotal">0</strong></div>
    </section>

    <section class="calendar-card">
        <div class="calendar-header">
            <div><span class="kicker">SEU PLANEJAMENTO</span><h2 id="monthTitle">Mês</h2></div>
            <div class="calendar-actions">
                <button class="today-button" id="goToday">Hoje</button>
                <button class="arrow" id="prevMonth" aria-label="Mês anterior">‹</button>
                <button class="arrow" id="nextMonth" aria-label="Próximo mês">›</button>
            </div>
        </div>
        <div class="weekdays">
            <span>DOM</span><span>SEG</span><span>TER</span><span>QUA</span><span>QUI</span><span>SEX</span><span>SÁB</span>
        </div>
        <div class="calendar-grid" id="calendarGrid"></div>
        <div class="legend"><span><i class="dot study"></i> Estudos</span><span><i class="dot personal"></i> Pessoal</span><span><i class="dot exam"></i> Provas e simulados</span><span><i class="dot other"></i> Outros</span></div>
    </section>

    <section class="events-section">
        <div class="events-heading"><div><span class="kicker">PROGRAMAÇÃO</span><h2 id="selectedTitle">Compromissos do dia</h2></div>
        <button class="text-button" id="addSelected">+ Adicionar</button></div>
        <div id="eventList" class="event-list"></div>
    </section>

    <footer class="footer"><span>FOCUS MED · FAMERP 2028</span><span>Um dia de cada vez.</span></footer>
</div>
</main>
</div>

<div class="overlay" id="overlay"></div>
<div class="modal" id="eventModal" aria-hidden="true">
    <div class="modal-header"><div><span class="kicker">SUA ORGANIZAÇÃO</span><h2 id="modalTitle">Novo compromisso</h2></div><button class="close" id="closeModal">×</button></div>
    <form id="eventForm">
        <input type="hidden" id="eventId">
        <label for="eventName">Nome do compromisso</label>
        <input id="eventName" maxlength="100" required placeholder="Ex.: Estudar Biologia">
        <div class="form-row">
            <div><label for="eventDate">Data</label><input type="date" id="eventDate" required></div>
            <div><label for="eventTime">Horário</label><input type="time" id="eventTime"></div>
        </div>
        <label for="eventCategory">Categoria</label>
        <select id="eventCategory">
            <option value="study">Estudos</option><option value="personal">Pessoal</option><option value="exam">Provas e simulados</option><option value="other">Outros</option>
        </select>
        <label for="eventDescription">Observações</label>
        <textarea id="eventDescription" rows="3" maxlength="500" placeholder="Detalhes do compromisso..."></textarea>
        <div class="modal-actions"><button type="button" class="cancel" id="cancelModal">Cancelar</button><button type="submit" class="primary">Salvar compromisso</button></div>
    </form>
</div>
</body>
</html>
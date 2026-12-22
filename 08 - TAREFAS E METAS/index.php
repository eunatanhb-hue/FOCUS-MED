<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$nome = $_SESSION['nome'] ?? $_SESSION['usuario_nome'] ?? 'Estudante';
$primeiroNome = explode(' ', trim($nome))[0] ?: 'Estudante';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#123e32">
<title>Tarefas e Metas | FOCUS MED</title>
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
        <a href="../07 - ALARMES/">◷ <span>Alarmes</span></a>
        <a class="active" href="./">✓ <span>Tarefas e metas</span></a>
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
    <button class="menu-toggle" id="menuToggle">☰</button>
    <div class="breadcrumb">FOCUS MED <span>/</span> Organização <span>/</span> <b>Tarefas e metas</b></div>
    <div class="top-user"><div class="user-avatar"><?php echo strtoupper(substr($primeiroNome,0,1)); ?></div><span><?php echo htmlspecialchars($primeiroNome,ENT_QUOTES,'UTF-8'); ?></span></div>
</header>

<section class="content">
    <div class="page-heading">
        <div>
            <div class="eyebrow">PLANEJE. EXECUTE. CONQUISTE.</div>
            <h1>Tarefas e metas<span>.</span></h1>
            <p>Transforme seus objetivos em pequenas conquistas diárias.</p>
        </div>
        <button class="primary-button" id="addTask">＋ Nova tarefa</button>
    </div>

    <section class="hero">
        <div>
            <span class="welcome-label">UM DIA DE CADA VEZ</span>
            <h2>Seu futuro começa<br>com o que você faz hoje.</h2>
            <p>Organize suas prioridades e acompanhe sua evolução.</p>
        </div>
        <div class="hero-symbol">✦</div>
    </section>

    <div class="stats">
        <article class="stat-card"><div class="stat-icon">▤</div><div><span>Total de tarefas</span><strong id="totalTasks">0</strong></div></article>
        <article class="stat-card"><div class="stat-icon">✓</div><div><span>Concluídas</span><strong id="doneTasks">0</strong></div></article>
        <article class="stat-card"><div class="stat-icon">◎</div><div><span>Em andamento</span><strong id="pendingTasks">0</strong></div></article>
    </div>

    <section class="progress-panel">
        <div class="progress-top">
            <div><span class="eyebrow">SEU DESEMPENHO</span><h2>Progresso geral</h2></div>
            <strong id="progressPercent">0%</strong>
        </div>
        <div class="progress-track"><div id="progressBar"></div></div>
        <p id="progressText">Você ainda não concluiu nenhuma tarefa. Vamos começar!</p>
    </section>

    <section class="tasks-section">
        <div class="section-heading">
            <div><span class="eyebrow">ORGANIZAÇÃO DIÁRIA</span><h2>Minhas tarefas</h2></div>
            <button class="secondary-button" id="addGoal">＋ Nova meta</button>
        </div>
        <div class="filters">
            <button class="filter active" data-filter="all">Todas</button>
            <button class="filter" data-filter="pending">Pendentes</button>
            <button class="filter" data-filter="done">Concluídas</button>
        </div>
        <div id="taskList" class="task-list"></div>
        <div id="emptyTasks" class="empty-state">
            <div class="empty-icon">✓</div>
            <h3>Nenhuma tarefa cadastrada</h3>
            <p>Adicione uma tarefa para começar a organizar seu dia.</p>
            <button class="primary-button" id="emptyAdd">Criar primeira tarefa</button>
        </div>
    </section>

    <section class="goals-section">
        <div class="section-heading">
            <div><span class="eyebrow">OBJETIVOS MAIORES</span><h2>Minhas metas</h2></div>
        </div>
        <div id="goalList" class="goal-grid"></div>
        <div id="emptyGoals" class="empty-goals">
            <span>✧</span>
            <p>Suas metas pessoais aparecerão aqui.</p>
            <button class="text-button" id="emptyGoalAdd">＋ Criar uma meta</button>
        </div>
    </section>

    <footer>FOCUS MED <span>•</span> Seu foco de hoje constrói seu amanhã.</footer>
</section>
</main>
</div>

<div class="modal-overlay" id="modalOverlay">
<section class="modal">
    <div class="modal-heading">
        <div><span class="eyebrow" id="modalEyebrow">ORGANIZE SUA ROTINA</span><h2 id="modalTitle">Nova tarefa</h2></div>
        <button class="close-modal" id="closeModal">×</button>
    </div>
    <form id="itemForm">
        <input type="hidden" id="itemId">
        <input type="hidden" id="itemType" value="task">
        <label for="itemTitle">Título</label>
        <input id="itemTitle" type="text" maxlength="100" placeholder="O que você precisa realizar?" required>
        <div class="form-row">
            <div><label for="itemCategory">Categoria</label>
                <select id="itemCategory">
                    <option>Estudos</option><option>Revisão</option><option>Simulados</option><option>Pessoal</option><option>Outros</option>
                </select>
            </div>
            <div id="priorityField"><label for="itemPriority">Prioridade</label>
                <select id="itemPriority"><option value="Alta">Alta</option><option value="Média" selected>Média</option><option value="Baixa">Baixa</option></select>
            </div>
        </div>
        <div id="dateField"><label for="itemDate">Prazo</label><input id="itemDate" type="date"></div>
        <div id="goalField" class="hidden"><label for="itemProgress">Progresso (%)</label><input id="itemProgress" type="number" min="0" max="100" value="0"></div>
        <label for="itemDescription">Descrição <span class="optional">(opcional)</span></label>
        <textarea id="itemDescription" rows="3" placeholder="Detalhes ou observações..."></textarea>
        <div class="modal-actions">
            <button type="button" class="cancel-button" id="cancelModal">Cancelar</button>
            <button type="submit" class="primary-button">Salvar</button>
        </div>
    </form>
</section>
</div>
<div class="toast" id="toast"></div>
<script src="script.js"></script>
</body>
</html>

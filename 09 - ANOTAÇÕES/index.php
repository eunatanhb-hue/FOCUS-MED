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
<title>Anotações | FOCUS MED</title>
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
        <a href="../08 - TAREFAS E METAS/">✓ <span>Tarefas e metas</span></a>
        <a class="active" href="./">✎ <span>Anotações</span></a>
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
    <div class="breadcrumb">FOCUS MED <span>/</span> Organização <span>/</span> <b>Anotações</b></div>
    <div class="top-user"><div class="user-avatar"><?php echo strtoupper(substr($primeiroNome,0,1)); ?></div><span><?php echo htmlspecialchars($primeiroNome,ENT_QUOTES,'UTF-8'); ?></span></div>
</header>

<section class="content">
    <div class="page-heading">
        <div>
            <div class="eyebrow">SUAS IDEIAS, SEMPRE POR PERTO</div>
            <h1>Anotações<span>.</span></h1>
            <p>Guarde pensamentos, aprendizados e informações importantes.</p>
        </div>
        <button class="primary-button" id="newNote">＋ Nova anotação</button>
    </div>

    <section class="hero">
        <div>
            <span class="welcome-label">UM ESPAÇO PARA SUAS IDEIAS</span>
            <h2>Registre hoje.<br>Revise quando precisar.</h2>
            <p>Um lugar organizado para tudo aquilo que merece ser lembrado.</p>
        </div>
        <div class="hero-symbol">✎</div>
    </section>

    <div class="stats">
        <article class="stat-card"><div class="stat-icon">▤</div><div><span>Total de anotações</span><strong id="totalNotes">0</strong></div></article>
        <article class="stat-card"><div class="stat-icon">★</div><div><span>Favoritas</span><strong id="favoriteNotes">0</strong></div></article>
        <article class="stat-card"><div class="stat-icon">◷</div><div><span>Categorias utilizadas</span><strong id="categoryCount">0</strong></div></article>
    </div>

    <section class="notes-section">
        <div class="section-heading">
            <div><span class="eyebrow">SUA BIBLIOTECA PESSOAL</span><h2>Todas as anotações</h2></div>
        </div>

        <div class="search-bar">
            <span>⌕</span>
            <input id="searchNotes" type="search" placeholder="Pesquisar por título ou conteúdo...">
        </div>

        <div class="filter-row">
            <div class="filters">
                <button class="filter active" data-category="Todas">Todas</button>
                <button class="filter" data-category="Estudos">Estudos</button>
                <button class="filter" data-category="Revisão">Revisão</button>
                <button class="filter" data-category="Pessoal">Pessoal</button>
                <button class="filter" data-category="Outros">Outros</button>
            </div>
            <button class="favorite-filter" id="favoriteFilter">★ Favoritas</button>
        </div>

        <div id="notesList" class="notes-grid"></div>

        <div id="emptyState" class="empty-state">
            <div class="empty-icon">✎</div>
            <h3>Nenhuma anotação encontrada</h3>
            <p>Comece criando sua primeira anotação.</p>
            <button class="primary-button" id="emptyNew">Criar anotação</button>
        </div>
    </section>

    <footer>FOCUS MED <span>•</span> Seu foco de hoje constrói seu amanhã.</footer>
</section>
</main>
</div>

<div class="modal-overlay" id="modalOverlay">
<section class="modal">
    <div class="modal-heading">
        <div><span class="eyebrow">REGISTRE SUAS IDEIAS</span><h2 id="modalTitle">Nova anotação</h2></div>
        <button class="close-modal" id="closeModal">×</button>
    </div>
    <form id="noteForm">
        <input type="hidden" id="noteId">
        <label for="noteTitle">Título da anotação</label>
        <input id="noteTitle" type="text" maxlength="100" placeholder="Dê um título à sua anotação..." required>
        <label for="noteCategory">Categoria</label>
        <select id="noteCategory">
            <option>Estudos</option>
            <option>Revisão</option>
            <option>Pessoal</option>
            <option>Ideias</option>
            <option>Outros</option>
        </select>
        <label for="noteContent">Conteúdo</label>
        <textarea id="noteContent" rows="9" placeholder="Escreva sua anotação aqui..." required></textarea>
        <label class="favorite-option"><input type="checkbox" id="noteFavorite"> ★ Adicionar aos favoritos</label>
        <div class="modal-actions">
            <button type="button" class="cancel-button" id="cancelModal">Cancelar</button>
            <button type="submit" class="primary-button">Salvar anotação</button>
        </div>
    </form>
</section>
</div>

<div class="toast" id="toast"></div>
<script src="script.js"></script>
</body>
</html>

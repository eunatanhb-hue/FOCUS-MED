<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nome = $_SESSION['nome'] ?? $_SESSION['usuario_nome'] ?? 'Estudante';
$primeiroNome = explode(' ', trim($nome))[0];
$visionBoard = '../14 - RECURSOS VISUAIS/02 - VISION BOARD/vision-board-2027.png';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123d32">
    <title>Início | FOCUS MED — FAMERP 2028</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="layout">

    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-symbol">F</div>
            <div>
                <strong>FOCUS MED</strong>
                <span>FAMERP 2028</span>
            </div>
        </div>

        <div class="menu-label">MENU PRINCIPAL</div>
        <nav class="menu">
            <a class="menu-item active" href="index.php"><span>⌂</span> Início</a>
            <a class="menu-item" href="../05 - AGENDA/index.php"><span>▦</span> Agenda</a>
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

        <div class="sidebar-bottom">
            <div class="sidebar-quote">“A constância constrói aquilo que a motivação começa.”</div>
            <div class="sidebar-tag">SUA JORNADA, SEU FUTURO.</div>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <button class="mobile-menu" id="mobileMenu" aria-label="Abrir menu">☰</button>
            <div class="breadcrumb">FOCUS MED <span>/</span> Início</div>
            <a class="profile-shortcut" href="../10 - PERFIL/index.php">
                <span class="profile-avatar"><?= htmlspecialchars(mb_substr($primeiroNome, 0, 1, 'UTF-8')) ?></span>
                <span><?= htmlspecialchars($primeiroNome) ?></span>
                <span class="profile-arrow">⌄</span>
            </a>
        </header>

        <div class="page">
            <section class="welcome">
                <div>
                    <div class="eyebrow"><span class="eyebrow-line"></span> SEU ESPAÇO DE CONQUISTAS</div>
                    <h1>Bom te ver, <em><?= htmlspecialchars($primeiroNome) ?>.</em></h1>
                    <p>Um passo de cada vez. Hoje é mais uma oportunidade de chegar onde você deseja.</p>
                    <div class="today-date" id="todayDate">Carregando data...</div>
                </div>
                <div class="welcome-decoration">FM<span>2028</span></div>
            </section>

            <section class="vision-section">
                <div class="section-heading">
                    <div>
                        <span class="section-kicker">NUNCA PERCA DE VISTA</span>
                        <h2>Seu motivo. Seu futuro.</h2>
                    </div>
                    <span class="section-note">VISION BOARD · 2027</span>
                </div>
                <div class="vision-card">
                    <img src="<?= htmlspecialchars($visionBoard) ?>" alt="Vision Board 2027" onerror="this.style.display='none'; this.parentElement.classList.add('vision-missing');">
                    <div class="vision-fallback">
                        <span>SEU FUTURO COMEÇA AGORA</span>
                        <strong>FOCUS MED</strong>
                        <p>Adicione sua imagem em Recursos Visuais / 02 - VISION BOARD.</p>
                    </div>
                </div>
            </section>

            <section class="countdown-section">
                <div class="countdown-copy">
                    <span class="section-kicker">UM OBJETIVO. UMA CONQUISTA.</span>
                    <h2>O caminho até a FAMERP.</h2>
                    <p>Continue construindo sua preparação todos os dias.</p>
                </div>
                <div class="countdown-number">
                    <strong id="daysLeft">—</strong>
                    <span>DIAS PARA A PROVA</span>
                </div>
            </section>

            <section class="section-block">
                <div class="section-heading">
                    <div>
                        <span class="section-kicker">ORGANIZE SUA JORNADA</span>
                        <h2>Seu espaço de estudos</h2>
                    </div>
                </div>
                <div class="shortcut-grid">
                    <a class="shortcut-card" href="../05 - AGENDA/index.php">
                        <span class="shortcut-icon">▦</span>
                        <strong>Agenda</strong>
                        <small>Organize seus compromissos</small>
                        <span class="shortcut-arrow">↗</span>
                    </a>
                    <a class="shortcut-card" href="../06 - CRONOGRAMAS/index.php">
                        <span class="shortcut-icon">◷</span>
                        <strong>Cronogramas</strong>
                        <small>Planeje sua rotina de estudos</small>
                        <span class="shortcut-arrow">↗</span>
                    </a>
                    <a class="shortcut-card" href="../08 - TAREFAS E METAS/index.php">
                        <span class="shortcut-icon">✓</span>
                        <strong>Tarefas e metas</strong>
                        <small>Acompanhe suas conquistas</small>
                        <span class="shortcut-arrow">↗</span>
                    </a>
                    <a class="shortcut-card" href="../09 - ANOTAÇÕES/index.php">
                        <span class="shortcut-icon">▤</span>
                        <strong>Anotações</strong>
                        <small>Guarde suas ideias importantes</small>
                        <span class="shortcut-arrow">↗</span>
                    </a>
                </div>
            </section>

            <section class="daily-message">
                <span class="message-mark">“</span>
                <div>
                    <span class="section-kicker">LEMBRETE DO DIA</span>
                    <p>Você não precisa fazer tudo de uma vez. Só precisa continuar.</p>
                </div>
            </section>

            <footer class="footer">
                <span>FOCUS MED <strong>·</strong> FAMERP 2028</span>
                <span>Construindo hoje o futuro que você deseja.</span>
            </footer>
        </div>
    </main>
</div>
<div class="mobile-overlay" id="mobileOverlay"></div>
</body>
</html>
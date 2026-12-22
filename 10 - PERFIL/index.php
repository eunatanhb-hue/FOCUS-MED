<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil | FOCUS MED</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <a href="../04 - INÍCIO/" class="brand">
            <span class="brand-icon">F</span>
            <span>FOCUS <b>MED</b><small>FAMERP 2028</small></span>
        </a>

        <div class="menu-label">MENU PRINCIPAL</div>
        <nav class="menu">
            <a href="../04 - INÍCIO/"><span>⌂</span> Início</a>
            <a href="../05 - AGENDA/"><span>▦</span> Agenda</a>
            <a href="../06 - CRONOGRAMAS/"><span>▤</span> Cronogramas</a>
            <a href="../07 - ALARMES/"><span>◷</span> Alarmes</a>
            <a href="../08 - TAREFAS E METAS/"><span>✓</span> Tarefas e metas</a>
            <a href="../09 - ANOTAÇÕES/"><span>✎</span> Anotações</a>
        </nav>

        <div class="menu-label secondary-label">PREFERÊNCIAS</div>
        <nav class="menu">
            <a href="../10 - PERFIL/" class="active"><span>◎</span> Meu perfil</a>
            <a href="../11 - CONFIGURAÇÕES/"><span>⚙</span> Configurações</a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-quote">“O futuro pertence a quem acredita na beleza dos seus sonhos.”</div>
            <div class="sidebar-version">FOCUS MED · 2027/2028</div>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <div class="breadcrumb">FOCUS MED <span>/</span> Meu perfil</div>
                <h1>Meu perfil</h1>
            </div>
            <div class="top-right">
                <span class="status-dot"></span>
                <span>Seu espaço pessoal</span>
            </div>
        </header>

        <section class="welcome">
            <div>
                <span class="eyebrow">SUA JORNADA, SUA HISTÓRIA</span>
                <h2>Um pouco sobre <em>você.</em></h2>
                <p>Organize suas informações e mantenha seus objetivos sempre por perto.</p>
            </div>
            <div class="welcome-symbol">✳</div>
        </section>

        <div class="profile-layout">
            <section class="profile-card">
                <div class="profile-cover">
                    <span>FOCUS MED · MY JOURNEY</span>
                </div>
                <div class="identity">
                    <div class="avatar-wrap">
                        <img id="avatarPreview" src="../14 - RECURSOS VISUAIS/03 - PERFIL/avatar-padrao.png" alt="Foto de perfil">
                        <label for="photoInput" class="photo-edit" title="Alterar foto">✎</label>
                    </div>
                    <input type="file" id="photoInput" accept="image/*" hidden>
                    <h2 id="displayName">Seu nome</h2>
                    <p id="displayRole">Futura estudante de Medicina</p>
                    <span class="profile-tag">✦ FAMERP 2028</span>
                </div>

                <div class="identity-divider"></div>

                <div class="mini-info">
                    <div><span>OBJETIVO</span><strong>Medicina</strong></div>
                    <div><span>INSTITUIÇÃO</span><strong>FAMERP</strong></div>
                    <div><span>ANO DE INGRESSO</span><strong>2028</strong></div>
                </div>
            </section>

            <section class="form-card">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">INFORMAÇÕES PESSOAIS</span>
                        <h2>Sobre mim</h2>
                    </div>
                    <span class="edit-symbol">✧</span>
                </div>

                <form id="profileForm">
                    <div class="field">
                        <label for="name">Nome completo</label>
                        <input type="text" id="name" maxlength="70" placeholder="Como deseja ser chamado?">
                    </div>

                    <div class="field">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" maxlength="120" placeholder="seuemail@email.com">
                    </div>

                    <div class="field">
                        <label for="bio">Minha apresentação</label>
                        <textarea id="bio" maxlength="400" rows="4" placeholder="Conte um pouco sobre você, seus sonhos e sua jornada..."></textarea>
                        <small class="counter" id="bioCounter">0/400</small>
                    </div>

                    <div class="field">
                        <label for="goal">Meu maior objetivo</label>
                        <input type="text" id="goal" maxlength="120" placeholder="Ex.: Conquistar minha vaga em Medicina">
                    </div>

                    <div class="field">
                        <label for="motto">Minha frase motivacional</label>
                        <input type="text" id="motto" maxlength="180" placeholder="Uma frase para lembrar todos os dias...">
                    </div>

                    <div class="field">
                        <label for="birth">Data de nascimento</label>
                        <input type="date" id="birth">
                    </div>

                    <div class="field">
                        <label for="instagram">Instagram (opcional)</label>
                        <input type="text" id="instagram" maxlength="60" placeholder="@seuusuario">
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-secondary" id="resetButton">Restaurar campos</button>
                        <button type="submit" class="btn-primary">Salvar alterações <span>→</span></button>
                    </div>
                    <p class="save-message" id="saveMessage" role="status"></p>
                </form>
            </section>
        </div>

        <section class="motivation-card">
            <div class="motivation-icon">✦</div>
            <div>
                <span class="eyebrow">LEMBRE-SE</span>
                <h3 id="mottoDisplay">Cada pequeno passo faz parte de uma grande conquista.</h3>
                <p>Sua dedicação de hoje constrói a realidade que você deseja viver amanhã.</p>
            </div>
        </section>

        <footer class="footer">FOCUS MED <span>·</span> Construindo hoje o futuro que você sonha.</footer>
    </main>
</div>
<script src="script.js"></script>
</body>
</html>
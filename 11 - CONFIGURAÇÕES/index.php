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
    <title>Configurações | FOCUS MED</title>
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
            <a href="../10 - PERFIL/"><span>◎</span> Meu perfil</a>
            <a href="../11 - CONFIGURAÇÕES/" class="active"><span>⚙</span> Configurações</a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-quote">“A disciplina de hoje é a conquista de amanhã.”</div>
            <div class="sidebar-version">FOCUS MED · 2027/2028</div>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <div class="breadcrumb">FOCUS MED <span>/</span> Preferências</div>
                <h1>Configurações</h1>
            </div>
            <div class="top-right"><span class="status-dot"></span> Personalize seu espaço</div>
        </header>

        <section class="welcome">
            <div>
                <span class="eyebrow">SEU ESPAÇO, DO SEU JEITO</span>
                <h2>Configurações e <em>preferências.</em></h2>
                <p>Personalize sua experiência para estudar com mais conforto e organização.</p>
            </div>
            <div class="welcome-symbol">⚙</div>
        </section>

        <div class="settings-layout">
            <nav class="settings-nav">
                <span class="nav-title">CENTRAL DE AJUSTES</span>
                <a href="#aparencia" class="selected"><span>◐</span> Aparência</a>
                <a href="#personalizacao"><span>✧</span> Personalização</a>
                <a href="#notificacoes"><span>♧</span> Notificações</a>
                <a href="#estudos"><span>▤</span> Preferências de estudo</a>
                <a href="#acessibilidade"><span>◎</span> Acessibilidade</a>
                <a href="#privacidade"><span>◇</span> Privacidade</a>
            </nav>

            <div class="settings-content">
                <section class="settings-card" id="aparencia">
                    <div class="card-heading">
                        <div class="heading-icon">◐</div>
                        <div>
                            <h2>Aparência</h2>
                            <p>Escolha como deseja visualizar seu ambiente de estudos.</p>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div><strong>Tema da interface</strong><small>Selecione a aparência do FOCUS MED.</small></div>
                        <select id="theme">
                            <option value="light">Claro</option>
                            <option value="dark">Escuro</option>
                            <option value="auto">Automático</option>
                        </select>
                    </div>

                    <div class="setting-item">
                        <div><strong>Prévia do tema</strong><small>Veja a aparência selecionada.</small></div>
                        <div class="theme-preview">
                            <div class="preview-light"><span></span><i></i><i></i></div>
                            <div class="preview-dark"><span></span><i></i><i></i></div>
                        </div>
                    </div>
                </section>

                <section class="settings-card" id="personalizacao">
                    <div class="card-heading">
                        <div class="heading-icon">✧</div>
                        <div>
                            <h2>Personalização</h2>
                            <p>Adapte os detalhes visuais à sua preferência.</p>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div><strong>Cor de destaque</strong><small>Escolha a cor principal da interface.</small></div>
                        <div class="color-options">
                            <button class="color-choice active" data-color="green" style="--choice:#174c3b" aria-label="Verde esmeralda"></button>
                            <button class="color-choice" data-color="sage" style="--choice:#748d77" aria-label="Verde sálvia"></button>
                            <button class="color-choice" data-color="blue" style="--choice:#52748b" aria-label="Azul"></button>
                            <button class="color-choice" data-color="wine" style="--choice:#855968" aria-label="Vinho"></button>
                            <button class="color-choice" data-color="brown" style="--choice:#9a8060" aria-label="Areia"></button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div><strong>Tamanho da interface</strong><small>Ajuste o tamanho dos elementos.</small></div>
                        <select id="fontSize">
                            <option value="normal">Padrão</option>
                            <option value="large">Grande</option>
                            <option value="small">Pequeno</option>
                        </select>
                    </div>
                </section>

                <section class="settings-card" id="notificacoes">
                    <div class="card-heading">
                        <div class="heading-icon">♧</div>
                        <div>
                            <h2>Notificações</h2>
                            <p>Defina quais avisos deseja receber neste navegador.</p>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div><strong>Lembretes de tarefas</strong><small>Avisos sobre tarefas e prazos.</small></div>
                        <label class="switch"><input type="checkbox" id="taskNotifications"><span></span></label>
                    </div>
                    <div class="setting-item">
                        <div><strong>Alarmes de estudo</strong><small>Permitir avisos dos alarmes cadastrados.</small></div>
                        <label class="switch"><input type="checkbox" id="alarmNotifications"><span></span></label>
                    </div>
                    <div class="setting-item">
                        <div><strong>Notificações do navegador</strong><small>Autorizar notificações quando disponíveis.</small></div>
                        <button class="btn-secondary" id="permissionButton">Solicitar permissão</button>
                    </div>
                    <p class="permission-info" id="permissionInfo"></p>
                </section>

                <section class="settings-card" id="estudos">
                    <div class="card-heading">
                        <div class="heading-icon">▤</div>
                        <div>
                            <h2>Preferências de estudo</h2>
                            <p>Configure alguns padrões para sua rotina.</p>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div><strong>Meta diária de estudos</strong><small>Quantidade de horas que deseja estudar por dia.</small></div>
                        <select id="dailyGoal">
                            <option value="2">2 horas</option>
                            <option value="3">3 horas</option>
                            <option value="4">4 horas</option>
                            <option value="5">5 horas</option>
                            <option value="6">6 horas</option>
                            <option value="7">7 horas</option>
                            <option value="8">8 horas</option>
                            <option value="10">10 horas</option>
                        </select>
                    </div>

                    <div class="setting-item">
                        <div><strong>Início da semana</strong><small>Escolha o primeiro dia do calendário.</small></div>
                        <select id="weekStart">
                            <option value="monday">Segunda-feira</option>
                            <option value="sunday">Domingo</option>
                        </select>
                    </div>

                    <div class="setting-item">
                        <div><strong>Som dos alarmes</strong><small>Preferência para os avisos sonoros.</small></div>
                        <label class="switch"><input type="checkbox" id="alarmSound"><span></span></label>
                    </div>
                </section>

                <section class="settings-card" id="acessibilidade">
                    <div class="card-heading">
                        <div class="heading-icon">◎</div>
                        <div>
                            <h2>Acessibilidade</h2>
                            <p>Melhore a leitura e a navegação.</p>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div><strong>Reduzir animações</strong><small>Diminuir movimentos e transições visuais.</small></div>
                        <label class="switch"><input type="checkbox" id="reduceMotion"><span></span></label>
                    </div>
                    <div class="setting-item">
                        <div><strong>Maior contraste</strong><small>Realçar textos e elementos da interface.</small></div>
                        <label class="switch"><input type="checkbox" id="highContrast"><span></span></label>
                    </div>
                </section>

                <section class="settings-card" id="privacidade">
                    <div class="card-heading">
                        <div class="heading-icon">◇</div>
                        <div>
                            <h2>Privacidade e dados</h2>
                            <p>Gerencie as informações salvas neste navegador.</p>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div><strong>Armazenamento local</strong><small>As preferências desta página ficam salvas neste navegador.</small></div>
                        <span class="local-badge">LOCAL</span>
                    </div>
                    <div class="setting-item danger-item">
                        <div><strong>Restaurar configurações</strong><small>Voltar às preferências originais do FOCUS MED.</small></div>
                        <button class="btn-danger" id="resetButton">Restaurar padrões</button>
                    </div>
                </section>

                <div class="bottom-actions">
                    <span id="saveStatus">Suas preferências são salvas automaticamente.</span>
                    <button class="btn-primary" id="saveButton">Salvar configurações <span>→</span></button>
                </div>
            </div>
        </div>

        <footer class="footer">FOCUS MED <span>·</span> Construindo hoje o futuro que você sonha.</footer>
    </main>
</div>
<script src="script.js"></script>
</body>
</html>
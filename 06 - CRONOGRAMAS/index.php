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
    <meta name="theme-color" content="#174c3b">
    <title>Meus Cronogramas | FOCUS MED</title>
    <link rel="stylesheet" href="style.css?v=20261222081300">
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
            <a href="../06 - CRONOGRAMAS/" class="active"><span>▤</span> Cronogramas</a>
            <a href="../07 - ALARMES/"><span>◷</span> Alarmes</a>
            <a href="../08 - TAREFAS E METAS/"><span>✓</span> Tarefas e metas</a>
            <a href="../09 - ANOTAÇÕES/"><span>✎</span> Anotações</a>
        </nav>

        <div class="menu-label secondary-label">PREFERÊNCIAS</div>
        <nav class="menu">
            <a href="../10 - PERFIL/"><span>◎</span> Meu perfil</a>
            <a href="../11 - CONFIGURAÇÕES/"><span>⚙</span> Configurações</a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-quote">“A constância transforma pequenos esforços em grandes conquistas.”</div>
            <div class="sidebar-version">FOCUS MED · 2027/2028</div>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <div class="breadcrumb">FOCUS MED <span>/</span> Organização</div>
                <h1>Meus cronogramas</h1>
            </div>
            <div class="top-right"><span class="status-dot"></span> Seu planejamento de estudos</div>
        </header>

        <section class="welcome">
            <div>
                <span class="eyebrow">ORGANIZE SUA ROTINA</span>
                <h2>Planeje. Organize. <em>Conquiste.</em></h2>
                <p>Monte sua semana de estudos com uma tabela simples, visual e totalmente editável.</p>
            </div>
            <div class="welcome-symbol">▦</div>
        </section>

        <section id="listView">
            <div class="section-top">
                <div>
                    <span class="eyebrow">SEU ESPAÇO DE ORGANIZAÇÃO</span>
                    <h2>Todos os cronogramas</h2>
                    <p>Crie uma tabela para cada objetivo ou rotina.</p>
                </div>
                <button class="btn-primary" id="newSchedule">＋ Novo cronograma</button>
            </div>

            <div class="schedule-grid" id="scheduleGrid"></div>

            <div class="empty-state" id="emptyState" hidden>
                <div class="empty-icon">▦</div>
                <h3>Seu planejamento começa aqui</h3>
                <p>Crie seu primeiro cronograma e organize seus horários da semana.</p>
                <button class="btn-primary" id="emptyCreate">＋ Criar meu primeiro cronograma</button>
            </div>
        </section>

        <section id="editorView" hidden>
            <div class="editor-heading">
                <div>
                    <button class="back-button" id="backButton">← Voltar aos cronogramas</button>
                    <div class="eyebrow">TABELA SEMANAL DE ESTUDOS</div>
                    <h2 id="editorTitle">Meu cronograma</h2>
                    <p>Edite as células diretamente e monte sua rotina.</p>
                </div>
                <div class="editor-actions">
                    <button class="btn-secondary" id="renameButton">✎ Renomear</button>
                    <button class="btn-primary" id="addRowButton">＋ Adicionar horário</button>
                </div>
            </div>

            <div class="table-toolbar">
                <div class="table-legend">
                    <span class="legend-dot"></span> Clique em uma célula para editar
                </div>
                <div class="table-actions">
                    <button class="small-button" id="clearButton">Limpar tabela</button>
                    <button class="small-button" id="duplicateButton">Duplicar cronograma</button>
                </div>
            </div>

            <div class="table-card">
                <div class="table-scroll">
                    <table id="weeklyTable">
                        <thead>
                            <tr>
                                <th class="time-heading">HORÁRIO</th>
                                <th>SEGUNDA-FEIRA</th>
                                <th>TERÇA-FEIRA</th>
                                <th>QUARTA-FEIRA</th>
                                <th>QUINTA-FEIRA</th>
                                <th>SEXTA-FEIRA</th>
                                <th>SÁBADO</th>
                                <th>DOMINGO</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody"></tbody>
                    </table>
                </div>
                <div class="table-footer">
                    <span>FOCUS MED · PLANEJAMENTO SEMANAL</span>
                    <span id="saveIndicator">Alterações salvas automaticamente</span>
                </div>
            </div>

            <section class="color-guide">
                <div>
                    <span class="eyebrow">IDENTIFICAÇÃO VISUAL</span>
                    <h3>Cores das atividades</h3>
                    <p>Escolha uma cor para cada matéria e mantenha sua tabela organizada.</p>
                </div>
                <div class="color-list">
                    <span><i style="background:#dce9dd"></i> Ciências</span>
                    <span><i style="background:#e7e2ef"></i> Exatas</span>
                    <span><i style="background:#f0e8d5"></i> Humanas</span>
                    <span><i style="background:#e9dddd"></i> Linguagens</span>
                    <span><i style="background:#dce8e9"></i> Revisão</span>
                    <span><i style="background:#eeeeea"></i> Intervalo</span>
                </div>
            </section>

            <div class="danger-zone">
                <div>
                    <strong>Excluir este cronograma</strong>
                    <small>Essa ação remove apenas este planejamento.</small>
                </div>
                <button class="btn-danger" id="deleteSchedule">Excluir cronograma</button>
            </div>
        </section>

        <footer class="footer">FOCUS MED <span>·</span> Construindo hoje o futuro que você sonha.</footer>
    </main>
</div>

<div class="modal-overlay" id="cellModal" hidden>
    <div class="modal">
        <button class="modal-close" id="closeModal">×</button>
        <span class="eyebrow">EDITAR CÉLULA</span>
        <h2>Atividade do horário</h2>
        <p id="modalDescription">Personalize sua atividade.</p>

        <label for="activityName">Matéria ou atividade</label>
        <input id="activityName" type="text" maxlength="60" placeholder="Ex.: Biologia, Matemática, Revisão...">

        <label for="activityColor">Cor da atividade</label>
        <select id="activityColor">
            <option value="green">Verde sálvia</option>
            <option value="blue">Azul suave</option>
            <option value="purple">Lavanda</option>
            <option value="sand">Areia</option>
            <option value="rose">Rosé</option>
            <option value="teal">Verde azulado</option>
            <option value="gray">Neutro</option>
            <option value="custom">Personalizada</option>
        </select>

        <div id="customColorWrap" hidden>
            <label for="customColor">Escolha sua cor</label>
            <input id="customColor" type="color" value="#dce9dd">
        </div>

        <div class="modal-actions">
            <button class="btn-secondary" id="clearCell">Limpar célula</button>
            <button class="btn-primary" id="saveCell">Salvar atividade</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="timeModal" hidden>
    <div class="modal">
        <button class="modal-close" id="closeTimeModal">×</button>
        <span class="eyebrow">NOVO HORÁRIO</span>
        <h2>Adicionar linha</h2>
        <p>Defina o horário que deseja incluir na tabela.</p>
        <label for="newTime">Horário</label>
        <input id="newTime" type="time" value="11:00">
        <div class="modal-actions">
            <button class="btn-secondary" id="cancelTime">Cancelar</button>
            <button class="btn-primary" id="confirmTime">Adicionar horário</button>
        </div>
    </div>
</div>

<script src="script.js?v=20261222081300"></script>
<script src="integracao.js"></script>
</body>
</html>
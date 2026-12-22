document.addEventListener('DOMContentLoaded', () => {
    const dataElemento = document.getElementById('todayDate');

    function atualizarData() {
        const data = new Date();

        if (dataElemento) {
            dataElemento.textContent = data.toLocaleDateString('pt-BR', {
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
        }
    }

    function atualizarContagem() {
        const hoje = new Date();
        hoje.setHours(0, 0, 0, 0);

        // Primeiro dia da prova FAMERP 2027
        const prova = new Date(2027, 11, 10);
        prova.setHours(0, 0, 0, 0);

        const diferenca = Math.max(
            0,
            Math.ceil((prova.getTime() - hoje.getTime()) / 86400000)
        );

        const contador = document.getElementById('daysLeft');

        if (contador) {
            contador.textContent = diferenca.toLocaleString('pt-BR');
        }
    }

    atualizarData();
    atualizarContagem();

    // Atualiza automaticamente enquanto a página estiver aberta.
    setInterval(() => {
        atualizarData();
        atualizarContagem();
    }, 60000);

    const menu = document.getElementById('sidebar');
    const overlay = document.getElementById('mobileOverlay');
    const botao = document.getElementById('mobileMenu');

    function fecharMenu() {
        menu?.classList.remove('open');
        overlay?.classList.remove('show');
    }

    botao?.addEventListener('click', () => {
        menu?.classList.toggle('open');
        overlay?.classList.toggle('show');
    });

    overlay?.addEventListener('click', fecharMenu);

    document.querySelectorAll('.menu-item').forEach(link => {
        link.addEventListener('click', fecharMenu);
    });
});